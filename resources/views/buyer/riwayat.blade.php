@extends('layouts.buyer')

@section('title', 'Riwayat Belanja')

@section('content')

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Belanja</h1>
        <p class="text-sm text-gray-400 mt-1">Semua pesanan yang pernah kamu buat</p>
    </div>

    @if($orders->count())
        <div class="space-y-4">
            @foreach($orders as $trx)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-5 py-3 border-b bg-gray-50">
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <i class="fas fa-store text-toko-green"></i>
                            <span class="font-medium text-gray-700">TokoKu</span>
                            <span class="text-gray-300">|</span>
                            <span>{{ $trx->created_at->format('d M Y') }}</span>
                        </div>
                        @php
                            $status = $trx->orderUpdate?->status ?? 'Proses';
                            $statusColor = match($status) {
                                'Selesai'     => 'bg-green-100 text-green-600',
                                'Pengantaran' => 'bg-blue-100 text-blue-600',
                                'Packing'     => 'bg-yellow-100 text-yellow-600',
                                default       => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="text-xs font-semibold px-3 py-1 rounded-full {{ $statusColor }}">
                            {{ $status }}
                        </span>
                    </div>

                    {{-- Produk --}}
                    <div class="flex items-center gap-4 px-5 py-4">
                        <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            @if($trx->product->gambar)
                                <img src="{{ asset('storage/' . $trx->product->gambar) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-gray-300"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">{{ $trx->product->nama_barang }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $trx->jumlah }} pcs × Rp {{ number_format($trx->product->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $trx->jenis_pembayaran }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400">Total</p>
                            <p class="font-bold text-toko-green">
                                Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    {{-- Tracking Status --}}
                    <div class="px-5 pb-5">
                        <div class="flex items-center">
                            @foreach(['Proses', 'Packing', 'Pengantaran', 'Selesai'] as $s)
                                @php
                                    $steps = ['Proses', 'Packing', 'Pengantaran', 'Selesai'];
                                    $currentIdx = array_search($status, $steps);
                                    $thisIdx = array_search($s, $steps);
                                    $done = $thisIdx <= $currentIdx;
                                @endphp
                                <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
                                    <div class="flex flex-col items-center">
                                        <div class="w-7 h-7 rounded-full text-xs flex items-center justify-center font-bold
                                            {{ $done ? 'bg-toko-green text-white' : 'bg-gray-200 text-gray-400' }}">
                                            @if($done)
                                                <i class="fas fa-check text-xs"></i>
                                            @else
                                                {{ $thisIdx + 1 }}
                                            @endif
                                        </div>
                                        <span class="text-xs mt-1 {{ $done ? 'text-toko-green font-medium' : 'text-gray-400' }}">
                                            {{ $s }}
                                        </span>
                                    </div>
                                    @if(!$loop->last)
                                        <div class="flex-1 h-0.5 mx-1 mb-4
                                            {{ $thisIdx < $currentIdx ? 'bg-toko-green' : 'bg-gray-200' }}">
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $orders->links() }}
        </div>

    @else
        <div class="text-center py-20 text-gray-400 flex-end">
            <i class="fas fa-shopping-bag text-6xl mb-4"></i>
            <p class="text-lg font-medium">Belum ada pesanan</p>
            <a href="{{ route('buyer.home') }}"
               class="mt-3 inline-block bg-toko-green text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-toko-green-dark transition">
                Mulai Belanja
            </a>
        </div>
    @endif

@endsection