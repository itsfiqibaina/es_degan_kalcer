<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::where('status', 'Diproses')
            ->whereDate('tanggal', now()->toDateString())
            ->latest('tanggal');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                    ->orWhere('menu', 'like', '%' . $search . '%');
            });
        }

        $transaksi = $query->paginate(10)->withQueryString();

        return view('pesanan.index', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.id' => ['required', 'integer', 'exists:menu,id'],
            'cart.*.qty' => ['required', 'integer', 'min:1'],
            'metode_pembayaran' => ['required', 'in:Cash,QRIS'],
            'payment' => ['nullable', 'numeric', 'min:0'],
        ]);

        if ($request->metode_pembayaran === 'Cash') {
            if (!$request->payment || $request->payment <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal pembayaran belum dipilih.'
                ], 422);
            }
        }

        try {
            $transaksi = DB::transaction(function () use ($request) {
                $tanggal = now();

                $subtotal = 0;
                $items = [];

                foreach ($request->cart as $item) {
                    $menu = Menu::lockForUpdate()->find($item['id']);

                    if (!$menu) {
                        throw new \Exception('Menu tidak ditemukan.');
                    }

                    $jumlah = (int) $item['qty'];

                    if ($jumlah > $menu->stok) {
                        throw new \Exception(
                            'Stok menu "' . $menu->nama_menu . '" tidak mencukupi.'
                        );
                    }

                    $harga = (int) $menu->harga;
                    $subtotalItem = $harga * $jumlah;

                    $subtotal += $subtotalItem;

                    $items[] = [
                        'id_menu' => $menu->id,
                        'nama_menu' => $menu->nama_menu,
                        'harga' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotalItem,
                    ];
                }

                $diskon = $subtotal >= 50000 ? 5000 : 0;
                $total = $subtotal - $diskon;

                if ($request->metode_pembayaran === 'Cash') {
                    if ((int) $request->payment < $total) {
                        throw new \Exception(
                            'Nominal pembayaran tidak mencukupi.'
                        );
                    }
                }

                $tanggalKode = $tanggal->format('dmy');

                $transaksiTerakhir = Transaksi::whereDate(
                    'tanggal',
                    $tanggal->toDateString()
                )
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

                if ($transaksiTerakhir) {
                    $kodeTerakhir = $transaksiTerakhir->kode_transaksi;
                    $nomorAntrian = (int) substr($kodeTerakhir, -3);
                    $nomorAntrian++;
                } else {
                    $nomorAntrian = 1;
                }

                $kodeTransaksi = 'ORD-' . $tanggalKode . '-' . str_pad(
                    $nomorAntrian,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $transaksi = Transaksi::create([
                    'kode_transaksi' => $kodeTransaksi,
                    'id_menu' => $items[0]['id_menu'],
                    'total_harga' => $total,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'tanggal' => $tanggal,
                    'status' => 'Diproses',
                    'menu' => $items,
                ]);

                foreach ($items as $item) {
                    Menu::where('id', $item['id_menu'])
                        ->decrement('stok', $item['jumlah']);
                }

                return $transaksi;
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
                'transaksi' => $transaksi,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:Diproses,Selesai,Dibatalkan'],
        ]);

        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('kasir.pesanan')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function riwayat(Request $request)
    {
        $query = Transaksi::whereIn('status', ['Selesai', 'Dibatalkan'])
            ->whereDate('tanggal', now()->toDateString())
            ->latest('tanggal');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', '%' . $search . '%')
                    ->orWhere('metode_pembayaran', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhere('menu', 'like', '%' . $search . '%');
            });
        }

        $transaksi = $query->get();

        return view('riwayat.index', compact('transaksi'));
    }

    public function detailRiwayat($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if (!in_array($transaksi->status, ['Selesai', 'Dibatalkan'])) {
            abort(404);
        }

        return view('riwayat.detail', compact('transaksi'));
    }

    public function kelola(Request $request)
    {
        $bulan = $request->input('bulan', '');
        $bulanTahun = $request->input('tahun', now()->format('Y'));

        $query = Transaksi::with('menuData')
            ->whereIn('status', ['Selesai', 'Dibatalkan'])
            ->whereYear('tanggal', $bulanTahun)
            ->latest('tanggal');

        if ($bulan && $bulan !== 'semua') {
            $query->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        if ($request->filled('kode_transaksi')) {
            $query->where('kode_transaksi', 'like', '%' . trim($request->kode_transaksi) . '%');
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalTransaksi = (clone $query)->count();

        $transaksiSelesai = (clone $query)
            ->where('status', 'Selesai')
            ->count();

        $transaksiDibatalkan = (clone $query)
            ->where('status', 'Dibatalkan')
            ->count();

        $totalNilaiTransaksi = (clone $query)
            ->where('status', 'Selesai')
            ->sum('total_harga');

        $transaksi = $query->paginate(10)->withQueryString();

        return view('riwayat.kelola', compact(
            'transaksi',
            'bulan',
            'bulanTahun',
            'totalTransaksi',
            'transaksiSelesai',
            'transaksiDibatalkan',
            'totalNilaiTransaksi'
        ));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::whereIn('status', ['Selesai', 'Dibatalkan'])
            ->findOrFail($id);

        $transaksi->delete();

        return redirect()->route('kasir.riwayat')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function downloadDataset(Request $request)
    {
        $bulan = $request->input('bulan', 'semua');
        $tahun = $request->input('tahun', now()->format('Y'));

        $query = Transaksi::with('menuData')
            ->whereIn('status', ['Selesai', 'Dibatalkan'])
            ->whereYear('tanggal', $tahun)
            ->latest('tanggal');

        if ($bulan !== 'semua') {
            $query->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        if ($request->filled('kode_transaksi')) {
            $query->where('kode_transaksi', 'like', '%' . trim($request->kode_transaksi) . '%');
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksi = $query->get();

        $namaBulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        if ($bulan === 'semua') {
            $filename = 'dataset_transaksi_semua_bulan_' . $tahun . '.csv';
        } else {
            $bulanAngka = substr($bulan, 5, 2);
            $nama = $namaBulan[$bulanAngka] ?? $bulanAngka;
            $filename = 'dataset_transaksi_' . $nama . '_' . $tahun . '.csv';
        }

        return response()->streamDownload(function () use ($transaksi) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Kode Transaksi',
                'Menu',
                'Jumlah',
                'Harga Menu',
                'Total Harga',
                'Metode Pembayaran',
                'Tanggal Transaksi',
                'Status'
            ]);

            foreach ($transaksi as $index => $item) {
                $menu = is_array($item->menu) ? $item->menu : [];

                fputcsv($handle, [
                    $index + 1,
                    $item->kode_transaksi,
                    $menu['nama_menu'] ?? ($item->menuData->nama_menu ?? '-'),
                    $menu['jumlah'] ?? '-',
                    $menu['harga'] ?? '-',
                    $item->total_harga,
                    $item->metode_pembayaran,
                    $item->tanggal?->format('d-m-Y H:i'),
                    $item->status
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function editPesanan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'Diproses') {
            return redirect()->route('kasir.pesanan')
                ->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }

        $menus = Menu::where('stok', '>', 0)
            ->orderBy('nama_menu')
            ->get();

        return view('pesanan.edit', compact('transaksi', 'menus'));
    }

    public function updatePesanan(Request $request, $id)
    {
        $request->validate([
            'menu' => ['required', 'array', 'min:1'],
            'menu.*.id' => ['required', 'integer', 'exists:menu,id'],
            'menu.*.jumlah' => ['required', 'integer', 'min:0'],
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $transaksi = Transaksi::lockForUpdate()->findOrFail($id);

                if ($transaksi->status !== 'Diproses') {
                    throw new \Exception('Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
                }

                $menuLama = collect($transaksi->menu ?? [])->keyBy('id_menu');
                $menuBaru = collect($request->menu)->keyBy('id');

                $itemsBaru = [];
                $subtotal = 0;

                foreach ($menuLama as $idMenu => $itemLama) {
                    $jumlahLama = (int) ($itemLama['jumlah'] ?? 0);
                    $jumlahBaru = isset($menuBaru[$idMenu])
                        ? (int) $menuBaru[$idMenu]['jumlah']
                        : 0;

                    $menu = Menu::lockForUpdate()->find($idMenu);

                    if (!$menu) {
                        throw new \Exception('Menu tidak ditemukan.');
                    }

                    $selisih = $jumlahBaru - $jumlahLama;

                    if ($selisih > 0) {
                        if ($selisih > $menu->stok) {
                            throw new \Exception(
                                'Stok menu "' . $menu->nama_menu . '" tidak mencukupi.'
                            );
                        }

                        $menu->decrement('stok', $selisih);
                    } elseif ($selisih < 0) {
                        $menu->increment('stok', abs($selisih));
                    }

                    if ($jumlahBaru > 0) {
                        $harga = (int) $menu->harga;
                        $subtotalItem = $harga * $jumlahBaru;
                        $subtotal += $subtotalItem;

                        $itemsBaru[] = [
                            'id_menu' => $menu->id,
                            'nama_menu' => $menu->nama_menu,
                            'harga' => $harga,
                            'jumlah' => $jumlahBaru,
                            'subtotal' => $subtotalItem,
                        ];
                    }
                }

                foreach ($menuBaru as $idMenu => $itemBaru) {
                    if ($menuLama->has($idMenu)) {
                        continue;
                    }

                    $jumlahBaru = (int) ($itemBaru['jumlah'] ?? 0);

                    if ($jumlahBaru <= 0) {
                        continue;
                    }

                    $menu = Menu::lockForUpdate()->find($idMenu);

                    if (!$menu) {
                        throw new \Exception('Menu tidak ditemukan.');
                    }

                    if ($jumlahBaru > $menu->stok) {
                        throw new \Exception(
                            'Stok menu "' . $menu->nama_menu . '" tidak mencukupi.'
                        );
                    }

                    $harga = (int) $menu->harga;
                    $subtotalItem = $harga * $jumlahBaru;
                    $subtotal += $subtotalItem;

                    $menu->decrement('stok', $jumlahBaru);

                    $itemsBaru[] = [
                        'id_menu' => $menu->id,
                        'nama_menu' => $menu->nama_menu,
                        'harga' => $harga,
                        'jumlah' => $jumlahBaru,
                        'subtotal' => $subtotalItem,
                    ];
                }

                if (empty($itemsBaru)) {
                    throw new \Exception('Minimal harus ada satu menu dalam pesanan.');
                }

                $diskon = $subtotal >= 50000 ? 5000 : 0;
                $total = $subtotal - $diskon;

                $transaksi->update([
                    'id_menu' => $itemsBaru[0]['id_menu'],
                    'menu' => array_values($itemsBaru),
                    'total_harga' => $total,
                ]);
            });

            return redirect()->route('kasir.pesanan')
                ->with('success', 'Pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('pesanan.edit', $id)
                ->with('error', $e->getMessage());
        }
    }
}