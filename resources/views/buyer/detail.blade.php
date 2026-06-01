@extends('layouts.buyer')

@section('title', $product->nama_barang)

@section('content')

    {{-- Breadcrumb --}}
    <div class="text-sm text-gray-400 mb-4 flex items-center gap-2">
        <a href="{{ route('buyer.home') }}" class="hover:text-toko-green transition">Beranda</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-600 font-medium truncate">{{ $product->nama_barang }}</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- Kiri: Gambar --}}
        <div class="space-y-3">
            <div class="bg-white rounded-xl shadow-sm p-4 flex items-center justify-center aspect-square overflow-hidden">
                @if($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}"
                         class="w-full h-full object-contain rounded-lg">
                @else
                    <div class="flex flex-col items-center text-gray-300">
                        <i class="fas fa-image text-8xl"></i>
                        <p class="text-sm mt-2">Tidak ada gambar</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kanan: Info --}}
        <div class="space-y-4">

            {{-- Nama & Harga --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-xs text-gray-400 mb-1">Takapedia Official Store</p>
                <h1 class="text-xl font-bold text-gray-800 leading-snug mb-3">{{ $product->nama_barang }}</h1>

                {{-- Rating placeholder --}}
                <div class="flex items-center gap-2 mb-3">
                    <div class="flex text-yellow-400 text-sm">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-sm text-gray-500">4.5</span>
                    <span class="text-gray-300">|</span>
                    <span class="text-sm text-gray-500">{{ rand(10, 999) }} terjual</span>
                </div>

                <div class="bg-toko-green-light rounded-xl p-4">
                    <p class="text-3xl font-bold text-toko-green">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Pengiriman --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <p class="text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-truck text-toko-green mr-2"></i> Pengiriman
                </p>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-gray-400 w-4"></i>
                        <span>Dikirim dari <span class="font-medium text-gray-800">Jember, Jawa Timur</span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shipping-fast text-toko-green w-4"></i>
                        <span>Estimasi tiba <span class="font-medium text-gray-800">2-3 hari kerja</span></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-shield-alt text-toko-green w-4"></i>
                        <span>Dijamin <span class="font-medium text-gray-800">Proteksi Pembeli</span></span>
                    </div>
                </div>
            </div>

            {{-- Stok & Pembayaran --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-sm font-semibold text-gray-700">Detail Produk</p>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between py-2 border-b border-gray-50">
                        <span class="text-gray-400">Stok</span>
                        <span class="{{ $product->stok > 0 ? 'text-gray-800 font-medium' : 'text-red-500 font-medium' }}">
                            @if($product->stok == 0)
                                Habis
                            @elseif($product->stok <= 5)
                                Tersisa {{ $product->stok }}
                            @else
                                {{ $product->stok }} tersedia
                            @endif
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-gray-50">
                        <span class="text-gray-400">Pembayaran</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold
                            {{ $product->jenis_pembayaran == 'COD' ? 'bg-blue-100 text-blue-600' :
                               ($product->jenis_pembayaran == 'Transfer' ? 'bg-yellow-100 text-yellow-600' :
                               'bg-toko-green-light text-toko-green') }}">
                            {{ $product->jenis_pembayaran }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-gray-400">Kondisi</span>
                        <span class="text-gray-800 font-medium">Baru</span>
                    </div>
                </div>
            </div>

            {{-- Tombol Beli --}}
            @if($product->stok > 0)
            <div class="flex gap-3">
                <button class="flex-1 border-2 border-toko-green text-toko-green hover:bg-toko-green-light font-bold py-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fas fa-heart"></i> Wishlist
                </button>
                <a href="{{ route('buyer.checkout', $product->id) }}"
                   class="flex-1 bg-toko-green hover:bg-toko-green-dark text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
                    <i class="fas fa-shopping-cart"></i> Beli Sekarang
                </a>
            </div>
            @else
            <button disabled
                class="w-full bg-gray-200 text-gray-400 font-bold py-3 rounded-xl cursor-not-allowed flex items-center justify-center gap-2">
                <i class="fas fa-times-circle"></i> Stok Habis
            </button>
            @endif

        </div>
    </div>

    {{-- Deskripsi Produk --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <div class="w-1 h-5 bg-toko-green rounded-full"></div>
            Deskripsi Produk
        </h2>
        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
            {{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}
        </p>
    </div>

    {{-- Produk Lainnya --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <div class="w-1 h-5 bg-toko-green rounded-full"></div>
            Produk Lainnya
        </h2>
        @php
            $others = \App\Models\Product::where('id', '!=', $product->id)->where('stok', '>', 0)->take(5)->get();
        @endphp
        @if($others->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach($others as $other)
            <a href="{{ route('buyer.product.show', $other->id) }}"
               class="group hover:shadow-md transition rounded-xl overflow-hidden border border-gray-100">
                <div class="aspect-square overflow-hidden bg-gray-50">
                    @if($other->gambar)
                        <img src="{{ asset('storage/' . $other->gambar) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-gray-300 text-2xl"></i>
                        </div>
                    @endif
                </div>
                <div class="p-2">
                    <p class="text-xs text-gray-700 font-medium line-clamp-2">{{ $other->nama_barang }}</p>
                    <p class="text-toko-green font-bold text-sm mt-1">
                        Rp {{ number_format($other->harga, 0, ',', '.') }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        @else
            <p class="text-sm text-gray-400">Tidak ada produk lainnya.</p>
        @endif
    </div>

@endsection