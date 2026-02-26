<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /**
         * Blade directive untuk menampilkan denda dengan format
         * @dendaInfo($transaksi)
         */
        Blade::directive('dendaInfo', function ($expression) {
            return "<?php
                \$model = $expression;
                \$denda = \$model->denda_terkini ?? \$model->denda;
                \$hariTerlambat = \$model->hari_terlambat ?? 0;
                if (\$denda > 0) {
                    echo '<span class=\"text-danger fw-bold\">Rp ' . number_format(\$denda, 0, ',', '.') . '</span>';
                    echo '<br><small class=\"text-muted\">' . \$hariTerlambat . ' hari terlambat</small>';
                } else {
                    echo '<span class=\"text-success\">-</span>';
                }
            ?>";
        });

        /**
         * Blade directive untuk menampilkan denda saja tanpa info hari
         * @denda($transaksi)
         */
        Blade::directive('denda', function ($expression) {
            return "<?php
                \$model = $expression;
                \$denda = \$model->denda_terkini ?? \$model->denda;
                if (\$denda > 0) {
                    echo '<span class=\"badge bg-danger\">Rp ' . number_format(\$denda, 0, ',', '.') . '</span>';
                } else {
                    echo '<span class=\"badge bg-success\">-</span>';
                }
            ?>";
        });
    }
}
