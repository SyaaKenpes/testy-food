<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Kontak;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mengirim variabel $unreadKontak ke semua view secara global
        View::composer('*', function ($view) {
            $unreadKontak = Kontak::where('is_read', 0)->count();
            $view->with('unreadKontak', $unreadKontak);
        });
    }
}