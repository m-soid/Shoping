<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Transaction::with(['user', 'product', 'orderUpdate'])->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'product', 'orderUpdate']);
        return view('admin.orders.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:Proses,Packing,Pengantaran,Selesai',
        ]);

        if ($transaction->orderUpdate) {
            $transaction->orderUpdate->update(['status' => $request->status]);
        } else {
            OrderUpdate::create([
                'transaction_id' => $transaction->id,
                'status'         => $request->status,
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan berhasil diupdate!');
    }
}