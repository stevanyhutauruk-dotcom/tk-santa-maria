<?php

namespace App\Providers;

use App\Models\Kontak;
use App\Models\Sekolah;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Data bersama untuk header/footer template Guest (top bar, footer, peta).
        // Dibungkus try/catch agar layout tetap tampil walau database belum siap.
        View::composer('layouts.guest', function ($view) {
            try {
                $view->with('sekolahLayout', Sekolah::first());
                $view->with('kontakLayout', Kontak::orderBy('urutan')->get());
            } catch (\Throwable $e) {
                $view->with('sekolahLayout', null);
                $view->with('kontakLayout', collect());
            }
        });
    }
}
