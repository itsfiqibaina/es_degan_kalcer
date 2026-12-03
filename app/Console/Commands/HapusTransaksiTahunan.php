<?php

namespace App\Console\Commands;

use App\Models\Transaksi;
use Illuminate\Console\Command;

class HapusTransaksiTahunan extends Command
{
    protected $signature = 'transaksi:hapus-tahunan';

    protected $description = 'Menghapus transaksi dari tahun sebelumnya';

    public function handle()
    {
        $tahunSebelumnya = now()->subYear()->year;

        $jumlah = Transaksi::whereIn('status', ['Selesai', 'Dibatalkan'])
            ->whereYear('tanggal', $tahunSebelumnya)
            ->delete();

        $this->info(
            "Berhasil menghapus {$jumlah} transaksi tahun {$tahunSebelumnya}."
        );

        return Command::SUCCESS;
    }
}