@extends('layouts.buyer')

@section('title', 'Belanja Online')

@section('content')

    {{-- BANNER SLIDER --}}
    <div class="relative rounded-xl h-80 overflow-hidden mb-6">
        <div class="relative h-80">

            <div class="absolute inset-0 duration-500">
                <img src="https://p16-images-comn-sg.tokopedia-static.net/tos-alisg-i-zr7vqa5nfb-sg/80fb157851484688b1aebdfbf4b4bdaf~tplv-zr7vqa5nfb-image.image"
                     class="w-full h-full object-cover">
            </div>

            {{-- Label Kanan --}}
            <div class="absolute bottom-3 right-4 bg-black bg-opacity-40 text-white text-xs px-3 py-1 rounded-full">
                Lihat Promo Lainnya
            </div>

        </div>
    </div>

    {{-- KATEGORI --}}
    <div class="bg-white rounded-xl p-4 mb-6 shadow-sm">
        <div class="flex items-center gap-4 overflow-x-auto pb-1">
            @foreach([
                ['icon' => 'fa-align-justify', 'label' => 'Kategori'],
                ['icon' => 'fa-mobile-alt', 'label' => 'Handphone'],
                ['icon' => 'fa-bolt', 'label' => 'Top-Up'],
                ['icon' => 'fa-headphones', 'label' => 'Elektronik'],
                ['icon' => 'fa-paw', 'label' => 'Hewan'],
                ['icon' => 'fa-wallet', 'label' => 'Keuangan'],
                ['icon' => 'fa-laptop', 'label' => 'Komputer'],
                ['icon' => 'fa-tshirt', 'label' => 'Fashion'],
                ['icon' => 'fa-running', 'label' => 'Olahraga'],
                ['icon' => 'fa-hamburger', 'label' => 'Makanan'],
            ] as $kategori)
            <button class="flex items-center gap-2 whitespace-nowrap border border-gray-200 hover:border-toko-green hover:text-toko-green text-gray-600 text-sm px-4 py-2 rounded-full transition">
                <i class="fas {{ $kategori['icon'] }}"></i>
                <span>{{ $kategori['label'] }}</span>
            </button>
            @endforeach
        </div>
    </div>

    {{-- Header Produk --}}
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-800">Semua Produk</h3>
        <span class="text-sm text-gray-400">{{ $products->total() }} produk tersedia</span>
    </div>

    {{-- Grid Produk --}}
    @if($products->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $product)
                <a href="{{ route('buyer.product.show', $product->id) }}"
                   class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden group">
                    <div class="aspect-square overflow-hidden bg-gray-50">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-4xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-3">
                        <p class="text-sm text-gray-700 font-medium line-clamp-2 leading-tight min-h-[2.5rem]">
                            {{ $product->nama_barang }}
                        </p>
                        <p class="text-toko-green font-bold mt-1">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-xs text-gray-400">Stok: {{ $product->stok }}</span>
                            <span class="text-xs bg-toko-green-light text-toko-green px-2 py-0.5 rounded-full font-medium">
                                {{ $product->jenis_pembayaran }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>

    @else
        <div class="text-center py-20 text-gray-400">
            <i class="fas fa-box-open text-6xl mb-4"></i>
            <p class="text-lg font-medium">Belum ada produk tersedia</p>
        </div>
    @endif

@endsection

@push('scripts')
<script>
    let current = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');

    function goToSlide(n) {
        slides[current].classList.add('hidden');
        dots[current].classList.remove('opacity-100', 'w-6');
        dots[current].classList.add('opacity-50', 'w-2');
        current = n;
        slides[current].classList.remove('hidden');
        dots[current].classList.add('opacity-100', 'w-6');
        dots[current].classList.remove('opacity-50', 'w-2');
    }

    function nextSlide() { goToSlide((current + 1) % slides.length); }
    function prevSlide() { goToSlide((current - 1 + slides.length) % slides.length); }

    setInterval(nextSlide, 4000);
</script>
@endpush