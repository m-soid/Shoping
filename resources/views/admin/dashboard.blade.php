@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-sm text-gray-500">Selamat datang kembali, <span class="text-toko-green font-semibold">{{ auth()->user()->name }}</span> 👋</p>
        </div>
        <div class="text-right hidden md:block">
            <p class="text-xs text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</p>
            <p class="text-sm font-semibold text-gray-700">{{ now()->format('H:i') }} WIB</p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total Produk --}}
        <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-toko-green to-toko-green-dark rounded-xl flex items-center justify-center shadow">
                    <i class="fas fa-box text-white text-lg"></i>
                </div>
                <span class="text-xs bg-toko-green-light text-toko-green px-2 py-1 rounded-full font-medium">Produk</span>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $totalProduk }}</p>
            <p class="text-xs text-gray-400 mt-1">Total produk aktif</p>
            <a href="{{ route('admin.products.index') }}"
               class="mt-3 flex items-center gap-1 text-xs text-toko-green hover:underline font-medium">
                Kelola Produk <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        {{-- Total Pesanan --}}
        <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center shadow">
                    <i class="fas fa-shopping-bag text-white text-lg"></i>
                </div>
                <span class="text-xs bg-blue-50 text-blue-500 px-2 py-1 rounded-full font-medium">Pesanan</span>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $totalPesanan }}</p>
            <p class="text-xs text-gray-400 mt-1">Total pesanan masuk</p>
            <a href="{{ route('admin.orders.index') }}"
               class="mt-3 flex items-center gap-1 text-xs text-blue-500 hover:underline font-medium">
                Lihat Pesanan <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        {{-- Total Pendapatan --}}
        <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center shadow">
                    <i class="fas fa-wallet text-white text-lg"></i>
                </div>
                <span class="text-xs bg-yellow-50 text-yellow-600 px-2 py-1 rounded-full font-medium">Pendapatan</span>
            </div>
            <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Dari transaksi lunas</p>
            <p class="mt-3 flex items-center gap-1 text-xs text-yellow-600 font-medium">
                <i class="fas fa-check-circle"></i> Sudah terkonfirmasi
            </p>
        </div>

        {{-- Total Pembeli --}}
        <div class="bg-white rounded-xl shadow-sm p-5 hover:shadow-md transition group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl flex items-center justify-center shadow">
                    <i class="fas fa-users text-white text-lg"></i>
                </div>
                <span class="text-xs bg-purple-50 text-purple-500 px-2 py-1 rounded-full font-medium">Pembeli</span>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $totalPembeli }}</p>
            <p class="text-xs text-gray-400 mt-1">Pengguna terdaftar</p>
            <p class="mt-3 flex items-center gap-1 text-xs text-purple-500 font-medium">
                <i class="fas fa-user-check"></i> Aktif berbelanja
            </p>
        </div>

    </div>

    {{-- Banner + Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Welcome Banner --}}
        <div class="lg:col-span-2 rounded-xl overflow-hidden relative">
            <img src="https://images.tokopedia.net/blog-tokopedia-com/uploads/2017/09/Banner-Blog-agent-Topseller.jpg"
                class="w-full h-full object-cover object-[0%_center] ">
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center px-8">
                <div class="text-white">
                    <p class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Panel Admin</p>
                    <h2 class="text-2xl font-bold mb-1">Kelola Toko dengan Mudah</h2>
                    <p class="text-sm opacity-80 mb-4">Pantau penjualan, kelola produk, dan update status pesanan.</p>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.products.create') }}"
                        class="bg-white text-toko-green text-sm font-bold px-4 py-2 rounded-lg hover:bg-gray-100 transition flex items-center gap-2">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                        class="bg-white bg-opacity-20 border border-white text-white text-sm font-bold px-4 py-2 rounded-lg hover:bg-opacity-30 transition flex items-center gap-2">
                            <i class="fas fa-list"></i> Lihat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-700 mb-4">Menu Cepat</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.products.create') }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-toko-green-light group transition">
                    <div class="w-9 h-9 bg-toko-green-light group-hover:bg-toko-green rounded-lg flex items-center justify-center transition">
                        <i class="fas fa-plus text-toko-green group-hover:text-white text-sm transition"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Tambah Produk</p>
                        <p class="text-xs text-gray-400">Tambah produk baru</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-50 group transition">
                    <div class="w-9 h-9 bg-blue-50 group-hover:bg-blue-500 rounded-lg flex items-center justify-center transition">
                        <i class="fas fa-shopping-bag text-blue-500 group-hover:text-white text-sm transition"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Daftar Pesanan</p>
                        <p class="text-xs text-gray-400">Kelola semua pesanan</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                </a>
                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-50 group transition">
                    <div class="w-9 h-9 bg-yellow-50 group-hover:bg-yellow-400 rounded-lg flex items-center justify-center transition">
                        <i class="fas fa-box text-yellow-500 group-hover:text-white text-sm transition"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Manajemen Produk</p>
                        <p class="text-xs text-gray-400">Edit & hapus produk</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 p-3 rounded-lg hover:bg-purple-50 group transition">
                    <div class="w-9 h-9 bg-purple-50 group-hover:bg-purple-500 rounded-lg flex items-center justify-center transition">
                        <i class="fas fa-user-cog text-purple-500 group-hover:text-white text-sm transition"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Edit Profil</p>
                        <p class="text-xs text-gray-400">Ubah data akun</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-300 ml-auto text-xs"></i>
                </a>
            </div>
        </div>
    </div>

@endsection