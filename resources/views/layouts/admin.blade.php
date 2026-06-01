<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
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

    {{-- TOP NAVBAR --}}
    <nav class="bg-gradient-to-r from-toko-green to-toko-green-dark shadow-lg fixed top-0 left-0 right-0 z-50">
        <div class="flex items-center justify-between px-6 h-16">

            {{-- Left: Hamburger + Logo --}}
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="text-white hover:bg-white hover:bg-opacity-20 w-9 h-9 rounded-lg flex items-center justify-center transition">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="text-white font-bold text-xl italic tracking-tight">Takapedia</span>
                    <span class="bg-white text-toko-green text-xs font-bold px-2 py-0.5 rounded-full">ADMIN</span>
                </a>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-3">

                {{-- Notif --}}
                <button class="relative text-white hover:bg-white hover:bg-opacity-20 w-9 h-9 rounded-lg flex items-center justify-center transition">
                    <i class="fas fa-bell"></i>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-400 rounded-full"></span>
                </button>

                {{-- Divider --}}
                <div class="w-px h-6 bg-white bg-opacity-30"></div>

                {{-- User --}}
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="hidden md:block">
                        <p class="text-white text-sm font-semibold leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-green-200 text-xs">Administrator</p>
                    </div>
                </div>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white text-sm font-semibold px-3 py-1.5 rounded-lg transition flex items-center gap-1.5">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden md:inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="flex pt-16 min-h-screen">

        {{-- SIDEBAR --}}
        <aside id="sidebar" class="w-60 bg-white shadow-md fixed top-16 left-0 bottom-0 z-40 transition-all duration-300 flex flex-col">

            {{-- User Info --}}
            <div class="p-4 bg-toko-green-light border-b">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-toko-green rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-toko-green font-medium">Administrator</p>
                    </div>
                </div>
            </div>

            {{-- Menu --}}
            <nav class="p-3 space-y-1 flex-1">
                <p class="text-xs text-gray-400 uppercase font-semibold px-3 mb-2 mt-1">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.dashboard') ? 'bg-toko-green text-white shadow-sm' : 'text-gray-600 hover:bg-toko-green-light hover:text-toko-green' }}">
                    <i class="fas fa-th-large w-4"></i>
                    <span>Dashboard</span>
                    @if(request()->routeIs('admin.dashboard'))
                        <i class="fas fa-chevron-right ml-auto text-xs opacity-70"></i>
                    @endif
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.products*') ? 'bg-toko-green text-white shadow-sm' : 'text-gray-600 hover:bg-toko-green-light hover:text-toko-green' }}">
                    <i class="fas fa-box w-4"></i>
                    <span>Manajemen Produk</span>
                    @if(request()->routeIs('admin.products*'))
                        <i class="fas fa-chevron-right ml-auto text-xs opacity-70"></i>
                    @endif
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.orders*') ? 'bg-toko-green text-white shadow-sm' : 'text-gray-600 hover:bg-toko-green-light hover:text-toko-green' }}">
                    <i class="fas fa-shopping-bag w-4"></i>
                    <span>Daftar Pesanan</span>
                    @if(request()->routeIs('admin.orders*'))
                        <i class="fas fa-chevron-right ml-auto text-xs opacity-70"></i>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('profile*') ? 'bg-toko-green text-white shadow-sm' : 'text-gray-600 hover:bg-toko-green-light hover:text-toko-green' }}">
                    <i class="fas fa-user-cog w-4"></i>
                    <span>Profil</span>
                    @if(request()->routeIs('profile*'))
                        <i class="fas fa-chevron-right ml-auto text-xs opacity-70"></i>
                    @endif
                </a>
            </nav>

            {{-- Sidebar Footer --}}
            <div class="p-4 border-t bg-gray-50">
                <p class="text-xs text-gray-400 text-center">© {{ date('Y') }} Takapedia</p>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div id="main-content" class="ml-60 flex-1 flex flex-col transition-all duration-300">
            <main class="flex-1 p-6">

                @if(session('success'))
                    <div class="mb-4 bg-toko-green-light border border-toko-green text-toko-green px-4 py-3 rounded-xl flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="bg-white border-t">
                <div class="px-6 py-5">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-500 mb-4">
                        <div>
                            <p class="font-bold text-toko-green italic text-base mb-1">Takapedia</p>
                            <p class="text-xs">Platform e-commerce terpercaya untuk bisnis Anda.</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700 mb-1 text-xs uppercase">Admin</p>
                            <div class="space-y-1 text-xs">
                                <p><a href="{{ route('admin.dashboard') }}" class="hover:text-toko-green transition">Dashboard</a></p>
                                <p><a href="{{ route('admin.products.index') }}" class="hover:text-toko-green transition">Produk</a></p>
                                <p><a href="{{ route('admin.orders.index') }}" class="hover:text-toko-green transition">Pesanan</a></p>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700 mb-1 text-xs uppercase">Akun</p>
                            <div class="space-y-1 text-xs">
                                <p><a href="{{ route('profile.edit') }}" class="hover:text-toko-green transition">Profil</a></p>
                                <p class="text-gray-400">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700 mb-1 text-xs uppercase">Ikuti Kami</p>
                            <div class="flex gap-3 text-lg">
                                <i class="fab fa-instagram hover:text-toko-green cursor-pointer transition"></i>
                                <i class="fab fa-twitter hover:text-toko-green cursor-pointer transition"></i>
                                <i class="fab fa-facebook hover:text-toko-green cursor-pointer transition"></i>
                            </div>
                        </div>
                    </div>
                    <div class="border-t pt-3 text-center text-xs text-gray-400">
                        © {{ date('Y') }} Takapedia Admin Panel. All rights reserved.
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main-content');
            sidebar.classList.toggle('-translate-x-full');
            main.classList.toggle('ml-60');
            main.classList.toggle('ml-0');
        }
    </script>

</body>
</html>