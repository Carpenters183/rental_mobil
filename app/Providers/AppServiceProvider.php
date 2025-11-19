<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
    public function boot()
    {
        // === Hitung notifikasi - DISABLE SEMENTARA ===
        
        // Transaksi
        // $notifTransaksi = DB::table('transaksis')->where('status', 'Menunggu Konfirmasi')->count();
        $notifTransaksi = 0;

        // Pengembalian
        // $notifPengembalian = DB::table('pengembalians')->where('status', 'Menunggu Konfirmasi')->count();
        $notifPengembalian = 0;

        // Reports
        // $notifReport = DB::table('reports')->where('status', 'Menunggu Balasan Admin')->count();
        $notifReport = 0;

        // Questions
        // $notifQuestion = DB::table('questions')->where('status', 'Menunggu Balasan Admin')->count();
        $notifQuestion = 0;

        // Total notif
        $notifCount = $notifTransaksi + $notifPengembalian + $notifReport + $notifQuestion;

        // === Bagikan ke semua view ===
        View::share('notifCount', $notifCount);
        View::share('notifTransaksi', $notifTransaksi);
        View::share('notifPengembalian', $notifPengembalian);
        View::share('notifReport', $notifReport);
        View::share('notifQuestion', $notifQuestion);
    }
}