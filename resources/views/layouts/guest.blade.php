<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Takapedia') }}</title>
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
<body class="font-sans antialiased">

    {{-- Navbar --}}
    <nav class="bg-white border-b shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="/" class="text-toko-green font-bold text-2xl italic">Takapedia</a>
                <span class="text-gray-300">|</span>
                <span class="text-gray-500 text-sm font-medium">Daftar</span>
            </div>
            <a href="#" class="text-toko-green text-sm font-semibold hover:underline">Butuh bantuan?</a>
        </div>
    </nav>

    {{-- Content --}}
    <div class="min-h-screen bg-toko-green flex flex-col">
        <div class="flex-1 flex items-center justify-center">
            {{ $slot }}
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

</body>
</html>