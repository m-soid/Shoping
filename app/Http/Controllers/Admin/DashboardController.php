<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk      = Product::count();
        $totalPesanan     = Transaction::count();
        $totalPendapatan  = Transaction::where('status_pembayaran', 'Lunas')->sum('total_harga');
        $totalPembeli     = User::where('role', 'pembeli')->count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'totalPendapatan',
            'totalPembeli'
        ));
    }
}