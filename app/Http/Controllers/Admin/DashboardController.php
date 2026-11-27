<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLayanan = Service::count();

        $totalTransaksi = Order::count();

        $totalProses = Order::whereIn('status', ['Antrean', 'Dicuci'])
            ->count();

        $totalSelesai = Order::where('status', 'Selesai')
            ->count();

        $totalPendapatan = Order::where('status', 'Selesai')
            ->sum('total_price');

        $transaksiTerbaru = Order::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalLayanan',
            'totalTransaksi',
            'totalProses',
            'totalSelesai',
            'totalPendapatan',
            'transaksiTerbaru'
        ));
    }
}
