@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daftar Pesanan</h1>
            <p class="text-sm text-gray-500">Total <span class="text-toko-green font-semibold">{{ $orders->total() }}</span> pesanan masuk</p>
        </div>
        {{-- Filter Status --}}
        <div class="flex items-center gap-2">
            @foreach(['Semua', 'Proses', 'Packing', 'Pengantaran', 'Selesai'] as $filter)
            <button class="text-xs px-3 py-1.5 rounded-full border font-medium transition
                {{ $filter == 'Semua' ? 'bg-toko-green text-white border-toko-green' : 'bg-white text-gray-500 border-gray-200 hover:border-toko-green hover:text-toko-green' }}">
                {{ $filter }}
            </button>
            @endforeach
        </div>
    </div>

    @if($orders->count())
        <div class="space-y-3 mb-6">
            @foreach($orders as $order)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">
                <div class="flex items-center gap-4 p-4">

                    {{-- Gambar Produk --}}
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 border">
                        @if($order->product->gambar)
                            <img src="{{ asset('storage/' . $order->product->gambar) }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-xl"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Info Produk & Pembeli --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold text-gray-800 truncate">{{ $order->product->nama_barang }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $order->jumlah }} pcs &bull; {{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <p class="text-toko-green font-bold text-lg whitespace-nowrap">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-3 mt-2">
                            {{-- Pembeli --}}
                            <div class="flex items-center gap-1.5">
                                <div class="w-5 h-5 bg-toko-green-light rounded-full flex items-center justify-center">
                                    <span class="text-toko-green text-xs font-bold">
                                        {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                    </span>
                                </div>
                                <span class="text-xs text-gray-600 font-medium">{{ $order->user->name }}</span>
                            </div>

                            {{-- Pembayaran --}}
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $order->jenis_pembayaran == 'COD' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600' }}">
                                {{ $order->jenis_pembayaran }}
                            </span>

                            {{-- Status --}}
                            @php
                                $status = $order->orderUpdate?->status ?? 'Proses';
                                $statusColor = match($status) {
                                    'Selesai' => 'bg-green-100 text-green-600',
                                    'Pengantaran' => 'bg-blue-100 text-blue-600',
                                    'Packing' => 'bg-yellow-100 text-yellow-600',
                                    default => 'bg-gray-100 text-gray-600'
                                };
                                $statusIcon = match($status) {
                                    'Selesai' => 'fa-check-circle',
                                    'Pengantaran' => 'fa-truck',
                                    'Packing' => 'fa-box',
                                    default => 'fa-clock'
                                };
                            @endphp
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium flex items-center gap-1 {{ $statusColor }}">
                                <i class="fas {{ $statusIcon }} text-xs"></i> {{ $status }}
                            </span>

                            {{-- Status Bayar --}}
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                {{ $order->status_pembayaran == 'Lunas' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                                {{ $order->status_pembayaran }}
                            </span>
                        </div>
                    </div>

                    {{-- Action --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="bg-toko-green hover:bg-toko-green-dark text-white text-xs font-semibold px-4 py-2 rounded-xl transition flex items-center gap-1.5">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </div>
                </div>

                {{-- Progress Bar Status --}}
                @php
                    $steps = ['Proses', 'Packing', 'Pengantaran', 'Selesai'];
                    $currentStep = array_search($status, $steps);
                @endphp
                <div class="px-4 pb-4">
                    <div class="flex items-center gap-1">
                        @foreach($steps as $i => $step)
                            <div class="flex-1 h-1 rounded-full {{ $i <= $currentStep ? 'bg-toko-green' : 'bg-gray-200' }} transition"></div>
                        @endforeach
                    </div>
                    <div class="flex justify-between mt-1">
                        @foreach($steps as $i => $step)
                            <span class="text-xs {{ $i <= $currentStep ? 'text-toko-green font-semibold' : 'text-gray-300' }}">{{ $step }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    @else
        <div class="bg-white rounded-xl shadow-sm py-20 text-center text-gray-400">
            <i class="fas fa-shopping-bag text-6xl mb-4 block text-gray-300"></i>
            <p class="text-lg font-semibold text-gray-500">Belum ada pesanan masuk</p>
            <p class="text-sm">Pesanan pembeli akan muncul di sini</p>
        </div>
    @endif

@endsection