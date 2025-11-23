<x-guest-layout>
    {{-- Container utama dibuat lebih sempit biar fokus (max-w-sm) --}}
    <div class="text-center max-w-sm mx-auto">
        
        {{-- HEADER SECTION: Dibuat sangat rapat --}}
        <div class="mb-8">
            {{-- Judul Besar --}}
            <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                SIMANDIS
            </h1>
            {{-- Subjudul (Kepanjangan) --}}
            <p class="text-sm text-gray-500 font-medium mt-1">
                Sistem Informasi Manajemen Arsip Digital
            </p>
        </div>

        {{-- AREA TOMBOL AKSI --}}
        <div>
            @if (Route::has('login'))
                @auth
                    {{-- SKENARIO 1: Kalau User SUDAH Login --}}
                    <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100 mb-4">
                        <p class="text-sm text-indigo-700 font-semibold mb-2">Halo, {{ Auth::user()->name }}!</p>
                        <a href="{{ url('/dashboard') }}" class="block w-full px-4 py-2.5 bg-indigo-600 text-white rounded-md font-bold tracking-wide hover:bg-indigo-700 transition duration-200 shadow text-sm">
                            Buka Dashboard
                        </a>
                    </div>
                @else
                    {{-- SKENARIO 2: Kalau User BELUM Login --}}
                    
                    {{-- Bagian Login --}}
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2 font-medium">Silakan masuk ke sistem</p>
                        <a href="{{ route('login') }}" class="block w-full px-4 py-3 bg-indigo-600 text-white rounded-lg font-bold tracking-wide hover:bg-indigo-700 transition duration-200 shadow-md text-sm uppercase">
                            Masuk / Login
                        </a>
                    </div>

                    {{-- Bagian Register (Jika diaktifkan) --}}
                    @if (Route::has('register'))
                        {{-- Divider Simpel (Tanpa garis ribet) --}}
                        <div class="text-center text-gray-400 text-xs my-3 font-medium">
                             — ATAU —
                        </div>

                        {{-- Tombol Register --}}
                        <div>
                             {{-- Label dan tombol didekatkan --}}
                            <a href="{{ route('register') }}" class="block w-full px-4 py-2.5 border border-gray-300 text-gray-600 rounded-lg font-semibold tracking-wide hover:bg-gray-50 hover:text-indigo-600 transition duration-200 text-sm">
                                Buat Akun Baru (Daftar)
                            </a>
                        </div>
                    @endif
                @endauth
            @endif
        </div>
    </div>
    
    {{-- Footer kecil --}}
    <div class="mt-10 text-center text-xs text-gray-400 leading-relaxed">
        &copy; {{ date('Y') }} Simandis Project.<br>
        Aplikasi Pengelolaan Arsip.
    </div>
</x-guest-layout>