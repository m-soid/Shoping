<x-guest-layout>
    <div class="w-full flex items-center justify-center py-12 px-4">
        <div class="max-w-5xl w-full flex flex-col md:flex-row items-center gap-10">

            {{-- Kiri: Branding --}}
            <div class="hidden md:flex flex-col items-center flex-1 text-white">
                <img src="https://downloadr2.apkmirror.com/wp-content/uploads/2025/10/77/68f9a1b2df38f_com.tokopedia.tkpd.png"
                     alt="Logo" class="w-72 mx-auto mb-6 rounded-lg drop-shadow-2xl">
                <h1 class="text-4xl font-bold">Bergabung Sekarang!</h1>
                <p class="mt-4 text-lg opacity-90 text-center">Daftar di Takapedia dan nikmati kemudahan belanja setiap hari.</p>
            </div>

            {{-- Kanan: Form --}}
            <div class="w-full md:w-1/2 bg-white shadow-2xl rounded-3xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Akun</h2>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama Lengkap"
                            class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2"
                            required autofocus>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email & No HP --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="Email"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2"
                                required>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                placeholder="Nomor HP (Opsional)"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2">
                        </div>
                    </div>

                    {{-- Role & Sosmed --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <select name="role"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2">
                                <option value="pembeli">Daftar sebagai Pembeli</option>
                                <option value="admin">Daftar sebagai Admin</option>
                            </select>
                        </div>
                        <div>
                            <input type="text" name="sosmed" value="{{ old('sosmed') }}"
                                placeholder="Instagram/Sosmed"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2">
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <textarea name="alamat" rows="2"
                            placeholder="Alamat Lengkap (Opsional)"
                            class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 resize-none">{{ old('alamat') }}</textarea>
                    </div>

                    {{-- Password --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <input type="password" name="password"
                                placeholder="Password"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2"
                                required>
                        </div>
                        <div>
                            <input type="password" name="password_confirmation"
                                placeholder="Konfirmasi Password"
                                class="block w-full border border-gray-300 focus:border-toko-green focus:ring-toko-green rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2"
                                required>
                        </div>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    {{-- Submit --}}
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-toko-green hover:bg-toko-green-dark text-white font-bold py-3 rounded-xl transition shadow-lg transform hover:scale-[1.02]">
                            DAFTAR SEKARANG
                        </button>
                    </div>

                    <p class="text-center text-sm text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-toko-green font-bold hover:underline">Masuk</a>
                    </p>

                </form>
            </div>
        </div>
    </div>
</x-guest-layout>