@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan</h1>
            <p class="text-sm text-gray-500">Order #{{ $transaction->id }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Pesanan --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Produk --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-box mr-2 text-toko-green"></i> Info Produk
                </h2>
                <div class="flex gap-4">
                    @if($transaction->product->gambar)
                        <img src="{{ asset('storage/' . $transaction->product->gambar) }}"
                             class="w-24 h-24 object-cover rounded-lg border">
                    @else
                        <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-gray-300 text-2xl"></i>
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-800 text-lg">{{ $transaction->product->nama_barang }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $transaction->product->deskripsi }}</p>
                        <p class="text-toko-green font-bold mt-2">
                            Rp {{ number_format($transaction->product->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Info Pembeli --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-user mr-2 text-toko-green"></i> Info Pembeli
                </h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Nama</span>
                        <span class="font-medium text-gray-800">{{ $transaction->user->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Email</span>
                        <span class="font-medium text-gray-800">{{ $transaction->user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Alamat</span>
                        <span class="font-medium text-gray-800">{{ $transaction->user->alamat ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">No. HP</span>
                        <span class="font-medium text-gray-800">{{ $transaction->user->no_hp ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Info Transaksi --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-receipt mr-2 text-toko-green"></i> Info Transaksi
                </h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Jumlah Beli</span>
                        <span class="font-medium text-gray-800">{{ $transaction->jumlah }} pcs</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Jenis Pembayaran</span>
                        <span class="font-medium text-gray-800">{{ $transaction->jenis_pembayaran }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status Pembayaran</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $transaction->status_pembayaran == 'Lunas' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                            {{ $transaction->status_pembayaran }}
                        </span>
                    </div>
                    <div class="flex justify-between border-t pt-2 mt-2">
                        <span class="text-gray-700 font-semibold">Total Harga</span>
                        <span class="text-toko-green font-bold text-lg">
                            Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-truck mr-2 text-toko-green"></i> Update Status
                </h2>

                {{-- Status Timeline --}}
                <div class="space-y-3 mb-6">
                    @foreach(['Proses', 'Packing', 'Pengantaran', 'Selesai'] as $s)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                            {{ $transaction->orderUpdate?->status == $s ? 'bg-toko-green text-white' : 'bg-gray-100 text-gray-400' }}">
                            {{ $loop->iteration }}
                        </div>
                        <span class="text-sm {{ $transaction->orderUpdate?->status == $s ? 'text-toko-green font-semibold' : 'text-gray-400' }}">
                            {{ $s }}
                        </span>
                        @if($transaction->orderUpdate?->status == $s)
                            <span class="ml-auto">
                                <i class="fas fa-check-circle text-toko-green"></i>
                            </span>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Form Update --}}
                <form action="{{ route('admin.orders.updateStatus', $transaction) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ubah Status</label>
                        <select name="status"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                            <option value="Proses" {{ $transaction->orderUpdate?->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Packing" {{ $transaction->orderUpdate?->status == 'Packing' ? 'selected' : '' }}>Packing</option>
                            <option value="Pengantaran" {{ $transaction->orderUpdate?->status == 'Pengantaran' ? 'selected' : '' }}>Pengantaran</option>
                            <option value="Selesai" {{ $transaction->orderUpdate?->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <button type="submit"
                        class="w-full bg-toko-green hover:bg-toko-green-dark text-white text-sm font-medium py-2 rounded-lg transition">
                        <i class="fas fa-save mr-1"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

    </div>

@endsection