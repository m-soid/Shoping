@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}"
           class="w-9 h-9 bg-white rounded-xl shadow-sm flex items-center justify-center text-gray-500 hover:text-toko-green hover:shadow-md transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Produk</h1>
            <p class="text-sm text-gray-500">Isi detail produk yang ingin dijual</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm flex gap-2">
            <i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i>
            <ul class="space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Form --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Nama & Deskripsi --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                        <div class="w-7 h-7 bg-toko-green-light rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-toko-green text-xs"></i>
                        </div>
                        Informasi Produk
                    </h2>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5 mt-1">Nama Barang <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green focus:border-transparent transition"
                            placeholder="Contoh: Kaos Polos Oversize">
                    </div>

                    <div class="mt-7">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-400">*</span></label>
                        <textarea name="deskripsi" rows="5"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green focus:border-transparent transition resize-none"
                            placeholder="Jelaskan detail produk, bahan, ukuran, dan keunggulannya...">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                {{-- Harga, Stok, Pembayaran --}}
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                        <div class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-blue-500 text-xs"></i>
                        </div>
                        Harga & Stok
                    </h2>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5 mt-1">Harga <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-400 font-medium">Rp</span>
                                <input type="number" name="harga" value="{{ old('harga') }}"
                                    class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green focus:border-transparent transition"
                                    placeholder="89000">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-400">
                                    <i class="fas fa-box"></i>
                                </span>
                                <input type="number" name="stok" value="{{ old('stok') }}"
                                    class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green focus:border-transparent transition"
                                    placeholder="50">
                            </div>
                        </div>
                    </div>

                    <div class="mt-7">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Pembayaran <span class="text-red-400">*</span></label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach(['Keduanya' => ['label' => 'COD & Transfer', 'icon' => 'fa-money-bill-wave', 'color' => 'toko-green'],
                                      'COD' => ['label' => 'COD', 'icon' => 'fa-truck', 'color' => 'blue-500'],
                                      'Transfer' => ['label' => 'Transfer', 'icon' => 'fa-university', 'color' => 'yellow-500']] as $value => $opt)
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_pembayaran" value="{{ $value }}"
                                    {{ old('jenis_pembayaran', 'Keduanya') == $value ? 'checked' : '' }}
                                    class="peer hidden">
                                <div class="border-2 border-gray-200 peer-checked:border-toko-green peer-checked:bg-toko-green-light rounded-xl p-3 text-center transition">
                                    <i class="fas {{ $opt['icon'] }} text-gray-400 peer-checked:text-toko-green text-lg mb-1 block"></i>
                                    <p class="text-xs font-semibold text-gray-600">{{ $opt['label'] }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            {{-- RIGHT: Upload Gambar --}}
            <div class="space-y-4">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-sm font-bold text-gray-700 mb-4 flex items-center gap-2">
                        <div class="w-7 h-7 bg-purple-50 rounded-lg flex items-center justify-center">
                            <i class="fas fa-image text-purple-500 text-xs"></i>
                        </div>
                        Foto Produk
                    </h2>

                    {{-- Preview Area --}}
                    <div id="preview-container"
                         class="relative w-full aspect-square rounded-xl border-2 border-dashed border-gray-200 overflow-hidden bg-gray-50 mb-3 cursor-pointer hover:border-toko-green transition"
                         onclick="document.getElementById('gambar-input').click()">

                        {{-- Placeholder --}}
                        <div id="placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-300">
                            <i class="fas fa-cloud-upload-alt text-5xl mb-3"></i>
                            <p class="text-sm font-medium text-gray-400">Klik untuk upload foto</p>
                            <p class="text-xs text-gray-300 mt-1">JPG, PNG max 2MB</p>
                        </div>

                        {{-- Preview Image --}}
                        <img id="preview" src="" alt="Preview"
                             class="absolute inset-0 w-full h-full object-cover hidden">

                        {{-- Overlay Edit --}}
                        <div id="overlay" class="absolute inset-0 bg-black bg-opacity-40 hidden items-center justify-center">
                            <div class="text-white text-center">
                                <i class="fas fa-camera text-2xl mb-1"></i>
                                <p class="text-xs font-medium">Ganti Foto</p>
                            </div>
                        </div>
                    </div>

                    <input type="file" id="gambar-input" name="gambar" accept="image/*" class="hidden"
                           onchange="previewImage(event)">

                    <button type="button" onclick="document.getElementById('gambar-input').click()"
                        class="w-full border-2 border-toko-green text-toko-green hover:bg-toko-green hover:text-white text-sm font-semibold py-2.5 rounded-xl transition flex items-center justify-center gap-2">
                        <i class="fas fa-upload"></i> Upload Foto
                    </button>

                    <p class="text-xs text-gray-400 text-center mt-2">Format: JPG, PNG. Maks: 2MB</p>
                </div>

                {{-- Submit --}}
                <div class="bg-white rounded-xl shadow-sm p-5 space-y-3">
                    <button type="submit"
                        class="w-full bg-toko-green hover:bg-toko-green-dark text-white font-bold py-3 rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}"
                        class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl transition flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');
            const overlay = document.getElementById('overlay');
            const container = document.getElementById('preview-container');

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');

            container.onmouseenter = () => overlay.classList.add('flex');
            container.onmouseleave = () => {};
        }
    </script>

@endsection