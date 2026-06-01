<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Takapedia</title>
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

    {{-- Navbar --}}
    <nav class="bg-white border-b shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-toko-green font-bold text-2xl italic">Takapedia</span>
                <span class="text-gray-300">|</span>
                <span class="text-gray-500 text-sm font-medium">Masuk</span>
            </div>
            <a href="#" class="text-toko-green text-sm font-semibold hover:underline">Butuh bantuan?</a>
        </div>
    </nav>

    {{-- Main --}}
    <div class="min-h-screen bg-toko-green flex flex-col">
        <div class="flex-1 flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-5xl flex items-center gap-16">

                {{-- Kiri: Branding --}}
                <div class="hidden md:flex flex-col items-center flex-1 text-white">
                    <img src="https://downloadr2.apkmirror.com/wp-content/uploads/2025/10/77/68f9a1b2df38f_com.tokopedia.tkpd.png"
                         class="w-72 h-72 rounded-lg shadow-xl object-cover mb-5">
                    <h1 class="text-4xl font-bold">Bergabung Sekarang!</h1>
                    <p class="mt-4 text-lg opacity-90 text-center">Daftar di Takapedia dan nikmati kemudahan belanja setiap hari.</p>
                </div>

                {{-- Kanan: Form --}}
                <div class="w-full md:w-1/2 bg-white shadow-2xl rounded-3xl p-8">

                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Masuk</h2>

                    @if(session('status'))
                        <div class="mb-4 bg-toko-green-light border border-toko-green text-toko-green px-4 py-3 rounded-xl text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="Email"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 @error('email') border-red-400 @enderror"
                                required autofocus>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <div class="relative">
                                <input type="password" id="password" name="password"
                                    placeholder="Password"
                                    class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 pr-10 @error('password') border-red-400 @enderror"
                                    required>
                                <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eye-icon" class="fas fa-eye-slash text-sm"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full bg-toko-green hover:bg-toko-green-dark text-white font-bold py-3 rounded-xl transition shadow-lg transform hover:scale-[1.02]">
                                MASUK
                            </button>
                        </div>

                        {{-- Lupa Password --}}
                        @if(Route::has('password.request'))
                            <div class="text-center">
                                <a href="{{ route('password.request') }}"
                                   class="text-toko-green text-sm font-semibold hover:underline">Lupa Password</a>
                            </div>
                        @endif

                    </form>

                    {{-- Divider --}}
                    <div class="flex items-center gap-3 my-5">
                        <div class="flex-1 h-px bg-gray-200"></div>
                        <span class="text-xs text-gray-400 uppercase">atau</span>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>

                    {{-- Daftar --}}
                    <p class="text-center text-sm text-gray-600">
                        Baru di Takapedia?
                        <a href="{{ route('register') }}" class="text-toko-green font-bold hover:underline">Daftar</a>
                    </p>

                </div>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="bg-white border-t">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm text-gray-500 mb-6">
                    <div>
                        <p class="font-bold italic text-toko-green text-lg mb-1">Takapedia</p>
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
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }
    </script>

</body>
</html>