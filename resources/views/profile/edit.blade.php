@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.buyer')

@section('title', 'Profil Saya')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    {{-- SIDEBAR KIRI --}}
    <div class="md:col-span-1 space-y-4">

        {{-- User Info --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-toko-green flex items-center justify-center flex-shrink-0">
                    <span class="text-white font-bold text-xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <p class="font-bold text-gray-800">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                </div>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium bg-toko-green-light text-toko-green">
                    <i class="fas fa-user w-4"></i> Biodata Diri
                </a>
                @if(auth()->user()->role === 'pembeli')
                <a href="{{ route('buyer.riwayat') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <i class="fas fa-shopping-bag w-4"></i> Pembelian
                </a>
                @else
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    <i class="fas fa-th-large w-4"></i> Dashboard
                </a>
                @endif
                <hr class="my-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt w-4"></i> Keluar
                    </button>
                </form>
            </nav>
        </div>

        {{-- Stats khusus buyer --}}
        @if(auth()->user()->role === 'pembeli')
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Statistik</p>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-shopping-bag text-toko-green w-4"></i>
                        Total Pesanan
                    </div>
                    <span class="font-bold text-gray-800">{{ auth()->user()->transactions()->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i class="fas fa-check-circle text-blue-500 w-4"></i>
                        Selesai
                    </div>
                    <span class="font-bold text-gray-800">{{ auth()->user()->transactions()->where('status_pembayaran', 'Lunas')->count() }}</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Kotak Masuk --}}
        @if(auth()->user()->role === 'pembeli')
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Kotak Masuk</p>
            <div class="space-y-2">
                <div class="flex items-center justify-between py-2 hover:bg-gray-50 rounded-lg px-2 cursor-pointer transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2"><i class="fas fa-comment text-toko-green w-4"></i> Chat</span>
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">0</span>
                </div>
                <div class="flex items-center justify-between py-2 hover:bg-gray-50 rounded-lg px-2 cursor-pointer transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2"><i class="fas fa-star text-toko-green w-4"></i> Ulasan</span>
                    <span class="text-sm text-gray-500">0</span>
                </div>
                <div class="flex items-center justify-between py-2 hover:bg-gray-50 rounded-lg px-2 cursor-pointer transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2"><i class="fas fa-headset text-toko-green w-4"></i> Pesan Bantuan</span>
                    <span class="text-sm text-gray-500">0</span>
                </div>
            </div>
        </div>

        {{-- Pembelian --}}
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Pembelian</p>
            <div class="space-y-2">
                @php
                    $statuses = [
                        ['label' => 'Menunggu Pembayaran', 'icon' => 'fa-clock', 'status' => 'Pending'],
                        ['label' => 'Dikemas', 'icon' => 'fa-box', 'status' => 'Packing'],
                        ['label' => 'Dikirim', 'icon' => 'fa-truck', 'status' => 'Pengantaran'],
                        ['label' => 'Selesai', 'icon' => 'fa-check-circle', 'status' => 'Selesai'],
                    ];
                @endphp
                @foreach($statuses as $s)
                <a href="{{ route('buyer.riwayat') }}"
                class="flex items-center justify-between py-2 hover:bg-gray-50 rounded-lg px-2 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2">
                        <i class="fas {{ $s['icon'] }} text-toko-green w-4"></i> {{ $s['label'] }}
                    </span>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- KONTEN KANAN --}}
    <div class="md:col-span-3 space-y-4">

        {{-- Tab Header --}}
        <div class="bg-white rounded-xl shadow-sm">
            <div class="flex border-b overflow-x-auto">
                @foreach(['biodata' => 'Biodata Diri', 'keamanan' => 'Keamanan'] as $tab => $label)
                <button onclick="switchTab('{{ $tab }}')"
                    id="tab-btn-{{ $tab }}"
                    class="tab-btn px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition
                    {{ $tab == 'biodata' ? 'border-toko-green text-toko-green' : 'border-transparent text-gray-500 hover:text-toko-green' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Tab Biodata --}}
            <div id="tab-biodata" class="p-6">

                @if(session('status') === 'profile-updated')
                    <div class="mb-4 bg-toko-green-light border border-toko-green text-toko-green px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
                        <i class="fas fa-check-circle"></i> Profil berhasil diperbarui!
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    {{-- Foto Profil --}}
                    <div class="text-center">
                        <div class="w-32 h-32 rounded-full bg-toko-green flex items-center justify-center mx-auto mb-4 border-4 border-toko-green-light shadow">
                            <span class="text-white font-bold text-5xl">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>
                        <button class="w-full border border-gray-300 text-gray-600 text-sm font-medium py-2 rounded-lg hover:border-toko-green hover:text-toko-green transition">
                            Pilih Foto
                        </button>
                        <p class="text-xs text-gray-400 mt-2">Maks. 10MB. JPG, PNG</p>
                        <div class="mt-4 space-y-2">
                            <button class="w-full border border-gray-200 text-gray-600 text-sm font-medium py-2 rounded-lg hover:border-toko-green hover:text-toko-green transition flex items-center justify-center gap-2">
                                <i class="fas fa-key text-sm"></i> Ubah Kata Sandi
                            </button>
                            <button class="w-full border border-gray-200 text-gray-600 text-sm font-medium py-2 rounded-lg hover:border-toko-green hover:text-toko-green transition flex items-center justify-center gap-2">
                                <i class="fas fa-lock text-sm"></i> PIN Akun
                            </button>
                            <button class="w-full border border-gray-200 text-gray-600 text-sm font-medium py-2 rounded-lg hover:border-toko-green hover:text-toko-green transition flex items-center justify-center gap-2">
                                <i class="fas fa-shield-alt text-sm"></i> Verifikasi Instan
                            </button>
                        </div>
                    </div>

                    {{-- Form --}}
                    <div class="md:col-span-2">
                        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            {{-- Nama --}}
                            <div class="flex items-center gap-4 py-3 border-b">
                                <span class="text-sm text-gray-500 w-28 flex-shrink-0">Nama</span>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                                @error('name')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="flex items-center gap-4 py-3 border-b">
                                <span class="text-sm text-gray-500 w-28 flex-shrink-0">Email</span>
                                <div class="flex-1 flex items-center gap-2">
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                        class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                                    <span class="bg-toko-green-light text-toko-green text-xs font-semibold px-2 py-1 rounded-full whitespace-nowrap">Terverifikasi</span>
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- No HP --}}
                            <div class="flex items-center gap-4 py-3 border-b">
                                <span class="text-sm text-gray-500 w-28 flex-shrink-0">Nomor HP</span>
                                <div class="flex-1 flex items-center gap-2">
                                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                        placeholder="08xxxxxxxxxx"
                                        class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                                    @if($user->no_hp)
                                        <span class="bg-toko-green-light text-toko-green text-xs font-semibold px-2 py-1 rounded-full whitespace-nowrap">Terverifikasi</span>
                                    @endif
                                </div>
                                @error('no_hp')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Sosmed --}}
                            <div class="flex items-center gap-4 py-3 border-b">
                                <span class="text-sm text-gray-500 w-28 flex-shrink-0">Instagram</span>
                                <input type="text" name="sosmed" value="{{ old('sosmed', $user->sosmed) }}"
                                    placeholder="@username"
                                    class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green">
                                @error('sosmed')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="flex items-start gap-4 py-3 border-b">
                                <span class="text-sm text-gray-500 w-28 flex-shrink-0 mt-2">Alamat</span>
                                <textarea name="alamat" rows="3"
                                    placeholder="Masukkan alamat lengkap"
                                    class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-toko-green resize-none">{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="bg-toko-green hover:bg-toko-green-dark text-white font-bold px-8 py-2.5 rounded-lg transition">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Tab Keamanan --}}
            <div id="tab-keamanan" class="p-6 hidden">
                <h3 class="text-base font-semibold text-gray-700 mb-5">Hapus Akun</h3>
                <div class="max-w-md">
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4 mb-4">
                        <p class="text-sm text-red-600 font-medium mb-1">⚠️ Perhatian!</p>
                        <p class="text-xs text-red-500">Setelah akun dihapus, semua data tidak bisa dikembalikan.</p>
                    </div>
                    <form method="POST" action="{{ route('profile.destroy') }}"
                          onsubmit="return confirm('Yakin ingin menghapus akun?')">
                        @csrf
                        @method('DELETE')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password"
                                placeholder="Masukkan password kamu"
                                class="w-full border border-red-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                            @error('password', 'userDeletion')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg transition flex items-center justify-center gap-2">
                            <i class="fas fa-trash"></i> Hapus Akun Saya
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function switchTab(tab) {
        document.querySelectorAll('[id^="tab-"]').forEach(el => {
            if (!el.id.startsWith('tab-btn')) el.classList.add('hidden');
        });
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-toko-green', 'text-toko-green');
            btn.classList.add('border-transparent', 'text-gray-500');
        });
        document.getElementById('tab-' + tab).classList.remove('hidden');
        const activeBtn = document.getElementById('tab-btn-' + tab);
        activeBtn.classList.add('border-toko-green', 'text-toko-green');
        activeBtn.classList.remove('border-transparent', 'text-gray-500');
    }
</script>
@endpush

@endsection