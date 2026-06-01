<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takapedia - @yield('title', 'Belanja Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'toko-green': '#03AC0E',
                        'toko-green-dark': '#028a0b',
                        'toko-green-light': '#e8f9e9',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 font-sans">

    {{-- TOP BAR --}}
    <div class="bg-white border-b text-xs text-gray-500 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 h-8 flex items-center justify-between">
            <span>🎉 Gratis Ongkir + Banyak Promo belanja di TokoKu!</span>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-toko-green transition">Tentang Kami</a>
                <a href="#" class="hover:text-toko-green transition">Pusat Bantuan</a>
                <a href="#" class="hover:text-toko-green transition">Promo</a>
            </div>
        </div>
    </div>

    {{-- MAIN NAVBAR --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center gap-6">

            {{-- Logo --}}
            <a href="{{ route('buyer.home') }}" class="text-toko-green font-bold text-2xl tracking-tight whitespace-nowrap italic">
                Takapedia
            </a>

            {{-- Kategori Button --}}
            <button class="hidden md:flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-toko-green transition whitespace-nowrap">
                <i class="fas fa-th-large"></i> Kategori
            </button>

            {{-- Search Bar --}}
            <div class="flex-1">
                <div class="flex border-2 border-toko-green rounded-lg overflow-hidden">
                    <input type="text" placeholder="Cari di Takapedia"
                        class="w-full px-4 py-2 text-sm focus:outline-none">
                    <button class="bg-toko-green hover:bg-toko-green-dark text-white px-5 py-2 transition">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            {{-- Nav Icons --}}
            <div class="flex items-center gap-5">

                {{-- Pesanan --}}
                <a href="{{ route('buyer.riwayat') }}"
                   class="flex flex-col items-center text-gray-500 hover:text-toko-green transition relative group">
                    <div class="relative">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center font-bold">
                            {{ auth()->user()->transactions()->count() }}
                        </span>
                    </div>
                    <span class="text-xs mt-0.5">Pesanan</span>
                </a>

                {{-- Profil Dropdown --}}
                <div class="relative group">
                    <button class="flex flex-col items-center text-gray-500 hover:text-toko-green transition">
                        <div class="w-7 h-7 rounded-full bg-toko-green-light flex items-center justify-center">
                            <span class="text-toko-green font-bold text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </div>
                        <span class="text-xs mt-0.5">{{ Str::limit(auth()->user()->name, 8) }}</span>
                    </button>

                    {{-- Dropdown --}}
                    <div class="absolute right-0 top-12 w-48 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="p-3 border-b">
                            <p class="font-semibold text-gray-800 text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:bg-toko-green-light hover:text-toko-green rounded-lg transition">
                                <i class="fas fa-user w-4"></i> Profil Saya
                            </a>
                            <a href="{{ route('buyer.riwayat') }}"
                               class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:bg-toko-green-light hover:text-toko-green rounded-lg transition">
                                <i class="fas fa-shopping-bag w-4"></i> Pesanan Saya
                            </a>
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-lg transition">
                                    <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Sub Navbar --}}
        <div class="border-t bg-white">
            <div class="max-w-7xl mx-auto px-4 h-9 flex items-center gap-6 overflow-x-auto">
                <a href="{{ route('buyer.home') }}"
                   class="text-xs whitespace-nowrap {{ request()->routeIs('buyer.home') ? 'text-toko-green font-semibold border-b-2 border-toko-green' : 'text-gray-500 hover:text-toko-green' }} transition pb-0.5">
                    Semua Produk
                </a>
                <a href="{{ route('buyer.riwayat') }}"
                   class="text-xs whitespace-nowrap {{ request()->routeIs('buyer.riwayat') ? 'text-toko-green font-semibold border-b-2 border-toko-green' : 'text-gray-500 hover:text-toko-green' }} transition pb-0.5">
                    Riwayat Belanja
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="text-xs whitespace-nowrap {{ request()->routeIs('profile.*') ? 'text-toko-green font-semibold border-b-2 border-toko-green' : 'text-gray-500 hover:text-toko-green' }} transition pb-0.5">
                    Profil Saya
                </a>
                @foreach(['Fashion', 'Elektronik', 'Handphone', 'Rumah Tangga', 'Olahraga'] as $cat)
                <a href="#"
                   class="text-xs whitespace-nowrap text-gray-500 hover:text-toko-green transition pb-0.5">
                    {{ $cat }}
                </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto px-4 pt-6 pb-10">

        @if(session('success'))
            <div class="mb-4 bg-toko-green-light border border-toko-green text-toko-green px-4 py-3 rounded-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t mt-10">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm text-gray-500 mb-6">
                <div>
                    <p class="font-bold text-gray-700 mb-2 italic text-toko-green text-lg">Takapedia</p>
                    <p class="text-xs">Belanja online terpercaya dengan harga terbaik.</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-2">Layanan</p>
                    <div class="space-y-1 text-xs">
                        <p>Tentang Kami</p>
                        <p>Pusat Bantuan</p>
                        <p>Karir</p>
                    </div>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-2">Transaksi</p>
                    <div class="space-y-1 text-xs">
                        <p>Cara Belanja</p>
                        <p>Pembayaran</p>
                        <p>Pengiriman</p>
                    </div>
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-2">Ikuti Kami</p>
                    <div class="flex gap-3 text-lg">
                        <i class="fab fa-instagram hover:text-toko-green cursor-pointer transition"></i>
                        <i class="fab fa-twitter hover:text-toko-green cursor-pointer transition"></i>
                        <i class="fab fa-facebook hover:text-toko-green cursor-pointer transition"></i>
                    </div>
                </div>
            </div>
            <div class="border-t pt-4 text-center text-xs text-gray-400">
                © {{ date('Y') }} Takapedia. Belanja Online Terpercaya.
            </div>
        </div>
    </footer>

    @stack('scripts')

</body>
</html>