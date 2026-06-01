@extends('layouts.buyer')

@section('title', 'Checkout')

@section('content')

    {{-- Breadcrumb --}}
    <div class="text-sm text-gray-400 mb-4">
        <a href="{{ route('buyer.home') }}" class="hover:text-toko-green">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('buyer.product.show', $product->id) }}" class="hover:text-toko-green">{{ $product->nama_barang }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-600">Checkout</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Form Checkout --}}
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-shopping-cart mr-2 text-toko-green"></i> Detail Pemesanan
                </h2>

                <form action="{{ route('buyer.checkout.store', $product->id) }}" method="POST">
                    @csrf

                    {{-- Info Produk --}}
                    <div class="flex gap-4 p-4 bg-gray-50 rounded-lg mb-5">
                        <div class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            @if($product->gambar)
                                <img src="{{ asset('storage/' . $product->gambar) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-image text-gray-300 text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $product->nama_barang }}</p>
                            <p class="text-toko-green font-bold mt-1">
                                Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">Stok tersedia: {{ $product->stok }}</p>
                        </div>
                    </div>

                    {{-- Jumlah --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="changeQty(-1)"
                                class="w-9 h-9 bg-gray-100 rounded-full font-bold text-gray-600 hover:bg-gray-200 transition text-lg">
                                −
                            </button>
                            <input type="number" id="qty" name="jumlah" value="1"
                                min="1" max="{{ $product->stok }}"
                                class="w-16 text-center border border-gray-300 rounded-lg py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                            <button type="button" onclick="changeQty(1)"
                                class="w-9 h-9 bg-gray-100 rounded-full font-bold text-gray-600 hover:bg-gray-200 transition text-lg">
                                +
                            </button>
                            <span class="text-xs text-gray-400">maks. {{ $product->stok }}</span>
                        </div>
                        @error('jumlah')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Pembayaran --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Pembayaran</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-3 border-2 border-gray-200 rounded-lg p-3 cursor-pointer has-[:checked]:border-toko-green has-[:checked]:bg-toko-green-light transition">
                                <input type="radio" name="jenis_pembayaran" value="COD" checked class="accent-toko-green">
                                <div>
                                    <p class="text-sm font-semibold">COD</p>
                                    <p class="text-xs text-gray-400">Bayar di tempat</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 border-2 border-gray-200 rounded-lg p-3 cursor-pointer has-[:checked]:border-toko-green has-[:checked]:bg-toko-green-light transition">
                                <input type="radio" name="jenis_pembayaran" value="Transfer" class="accent-toko-green">
                                <div>
                                    <p class="text-sm font-semibold">Transfer</p>
                                    <p class="text-xs text-gray-400">Transfer bank</p>
                                </div>
                            </label>
                        </div>
                        @error('jenis_pembayaran')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-toko-green hover:bg-toko-green-dark text-white font-bold py-3 rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i> Konfirmasi Pesanan
                    </button>
                </form>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div>
            <div class="bg-white rounded-xl shadow-sm p-5 sticky top-28">
                <h2 class="text-base font-semibold text-gray-700 mb-4">
                    <i class="fas fa-receipt mr-2 text-toko-green"></i> Ringkasan
                </h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-500">
                        <span>Harga satuan</span>
                        <span>Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Jumlah</span>
                        <span id="qty-summary">1</span>
                    </div>
                    <hr>
                    <div class="flex justify-between font-bold text-gray-800">
                        <span>Total</span>
                        <span id="total-harga" class="text-toko-green">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        const harga = {{ $product->harga }};
        const maxStok = {{ $product->stok }};

        function changeQty(delta) {
            const input = document.getElementById('qty');
            let val = parseInt(input.value) + delta;
            if (val < 1) val = 1;
            if (val > maxStok) val = maxStok;
            input.value = val;
            updateSummary(val);
        }

        document.getElementById('qty').addEventListener('input', function() {
            updateSummary(parseInt(this.value) || 1);
        });

        function updateSummary(qty) {
            document.getElementById('qty-summary').textContent = qty;
            document.getElementById('total-harga').textContent =
                'Rp ' + (harga * qty).toLocaleString('id-ID');
        }
    </script>

@endsection