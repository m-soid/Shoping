<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::with(['product', 'orderUpdate'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Berhasil',
            'data'    => $transactions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'       => 'required|exists:products,id',
            'jumlah'           => 'required|integer|min:1',
            'jenis_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $product = \App\Models\Product::findOrFail($request->product_id);

        if ($product->stok < $request->jumlah) {
            return response()->json([
                'message' => 'Stok tidak mencukupi',
            ], 422);
        }

        $total = $product->harga * $request->jumlah;

        $transaction = Transaction::create([
            'user_id'           => $request->user()->id,
            'product_id'        => $request->product_id,
            'jumlah'            => $request->jumlah,
            'total_harga'       => $total,
            'jenis_pembayaran'  => $request->jenis_pembayaran,
            'status_pembayaran' => 'Pending',
        ]);

        $product->decrement('stok', $request->jumlah);

        $transaction->orderUpdate()->create(['status' => 'Proses']);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'data'    => $transaction->load(['product', 'orderUpdate']),
        ], 201);
    }

    public function show(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'message' => 'Berhasil',
            'data'    => $transaction->load(['product', 'orderUpdate']),
        ]);
    }
}