<?php

namespace App\Console\Commands;

use App\Models\Transaksi;
use Illuminate\Console\Command;

class UpdateDendaOtomatis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transaksi:update-denda';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update denda otomatis untuk setiap buku yang terlambat dikembalikan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Ambil semua transaksi yang masih dipinjam dan sudah terlambat
            $transaksiTerlambat = Transaksi::overdue()->get();

            if ($transaksiTerlambat->isEmpty()) {
                $this->info('Tidak ada transaksi yang terlambat.');
                return Command::SUCCESS;
            }

            // Update denda untuk setiap transaksi
            foreach ($transaksiTerlambat as $transaksi) {
                $dendaLama = $transaksi->denda ?? 0;
                $transaksi->updateDendaOtomatis();
                $dendaBaru = $transaksi->denda;

                if ($dendaLama != $dendaBaru) {
                    $this->line("Transaksi ID {$transaksi->id} ({$transaksi->user->name}) - Denda: Rp " . 
                               number_format($dendaLama, 0, ',', '.') . " → Rp " . number_format($dendaBaru, 0, ',', '.'));
                }
            }

            $this->info("Total transaksi diperbarui: " . $transaksiTerlambat->count());
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Terjadi kesalahan: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
