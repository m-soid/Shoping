<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $orders = Transaction::with(['product', 'orderUpdate'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('buyer.riwayat', compact('orders'));
    }
}