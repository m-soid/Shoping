@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Produk</h1>
            <p class="text-sm text-gray-500">Total <span class="text-toko-green font-semibold">{{ $products->total() }}</span> produk tersedia</p>
        </div>
        <a href="{{ route('admin.products.create') }}"
           class="bg-toko-green hover:bg-toko-green-dark text-white text-sm font-bold px-5 py-2.5 rounded-xl transition flex items-center gap-2 shadow-sm">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="mb-4 bg-toko-green-light border border-toko-green text-toko-green px-4 py-3 rounded-xl flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- Grid Produk --}}
    @if($products->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">

                {{-- Gambar --}}
                <div class="relative aspect-square overflow-hidden bg-gray-50">
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                            <i class="fas fa-image text-5xl mb-2"></i>
                            <p class="text-xs">Belum ada gambar</p>
                        </div>
                    @endif

                    {{-- Badge Stok --}}
                    <div class="absolute top-2 left-2">
                        @if($product->stok == 0)
                            <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">Habis</span>
                        @elseif($product->stok <= 5)
                            <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-lg">Stok Tipis</span>
                        @endif
                    </div>

                    {{-- Badge Pembayaran --}}
                    <div class="absolute top-2 right-2">
                        <span class="text-xs font-bold px-2 py-1 rounded-lg
                            {{ $product->jenis_pembayaran == 'COD' ? 'bg-blue-500 text-white' :
                               ($product->jenis_pembayaran == 'Transfer' ? 'bg-yellow-500 text-white' :
                               'bg-toko-green text-white') }}">
                            {{ $product->jenis_pembayaran }}
                        </span>
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-4">
                    <p class="font-semibold text-gray-800 line-clamp-1 mb-1">{{ $product->nama_barang }}</p>
                    <p class="text-xs text-gray-400 line-clamp-2 mb-3">{{ $product->deskripsi }}</p>

                    <div class="flex items-center justify-between mb-3">
                        <p class="text-toko-green font-bold text-lg">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <i class="fas fa-box text-gray-400"></i>
                            <span>Stok: <span class="{{ $product->stok == 0 ? 'text-red-500 font-bold' : 'font-semibold' }}">{{ $product->stok }}</span></span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="flex-1 bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus produk {{ $product->nama_barang }}?')"
                              class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full bg-red-500 hover:bg-red-600 text-white text-xs font-bold py-2 rounded-lg transition flex items-center justify-center gap-1">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    @else
        <div class="bg-white rounded-xl shadow-sm py-20 text-center text-gray-400">
            <i class="fas fa-box-open text-6xl mb-4 block text-gray-300"></i>
            <p class="text-lg font-semibold text-gray-500">Belum ada produk</p>
            <p class="text-sm mb-5">Yuk tambah produk pertama kamu!</p>
            <a href="{{ route('admin.products.create') }}"
               class="bg-toko-green hover:bg-toko-green-dark text-white text-sm font-bold px-6 py-2.5 rounded-xl transition inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Produk Sekarang
            </a>
        </div>
    @endif

@endsection