<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();
        $kemarin = Carbon::yesterday();

        $penjualanHariIni = Transaksi::whereDate('tanggal', $hariIni)
            ->where('status', 'Selesai')
            ->sum('total_harga');

        $penjualanKemarin = Transaksi::whereDate('tanggal', $kemarin)
            ->where('status', 'Selesai')
            ->sum('total_harga');

        $transaksiHariIni = Transaksi::whereDate('tanggal', $hariIni)
            ->where('status', 'Selesai')
            ->count();

        $transaksiKemarin = Transaksi::whereDate('tanggal', $kemarin)
            ->where('status', 'Selesai')
            ->count();

        $transaksiHariIniData = Transaksi::whereDate('tanggal', $hariIni)
            ->where('status', 'Selesai')
            ->get();

        $produkTerjualHariIni = $transaksiHariIniData->sum(function ($transaksi) {
            return collect($transaksi->menu ?? [])->sum('jumlah');
        });

        $stokMenipis = Menu::where('stok', '<=', 5)->count();

        $persentasePenjualan = $penjualanKemarin > 0
            ? (($penjualanHariIni - $penjualanKemarin) / $penjualanKemarin) * 100
            : 0;

        $selisihTransaksi = $transaksiHariIni - $transaksiKemarin;

        $penjualanMingguan = Transaksi::select(
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('SUM(total_harga) as total')
            )
            ->where('status', 'Selesai')
            ->whereBetween('tanggal', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal')
            ->get();

        $semuaTransaksiSelesai = Transaksi::where('status', 'Selesai')
            ->get();

        $produkTerlarisData = [];

        foreach ($semuaTransaksiSelesai as $transaksi) {
            foreach ($transaksi->menu ?? [] as $item) {
                $idMenu = $item['id_menu'] ?? null;

                if (!$idMenu) {
                    continue;
                }

                if (!isset($produkTerlarisData[$idMenu])) {
                    $produkTerlarisData[$idMenu] = [
                        'id_menu' => $idMenu,
                        'nama_menu' => $item['nama_menu'] ?? 'Menu tidak tersedia',
                        'harga' => $item['harga'] ?? 0,
                        'jumlah_terjual' => 0,
                        'pendapatan' => 0,
                    ];
                }

                $jumlah = (int) ($item['jumlah'] ?? 0);
                $subtotal = (int) ($item['subtotal'] ?? 0);

                $produkTerlarisData[$idMenu]['jumlah_terjual'] += $jumlah;
                $produkTerlarisData[$idMenu]['pendapatan'] += $subtotal;
            }
        }

        $produkTerlaris = collect($produkTerlarisData)
            ->sortByDesc('jumlah_terjual')
            ->take(5)
            ->values();

        $transaksiTerbaru = Transaksi::latest('tanggal')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'penjualanHariIni',
            'penjualanKemarin',
            'transaksiHariIni',
            'transaksiKemarin',
            'produkTerjualHariIni',
            'stokMenipis',
            'persentasePenjualan',
            'selisihTransaksi',
            'penjualanMingguan',
            'produkTerlaris',
            'transaksiTerbaru'
        ));
    }
}