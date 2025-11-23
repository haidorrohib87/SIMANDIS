<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Sambutan Hangat --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600">Anda login sebagai <span class="font-bold uppercase text-blue-600">{{ Auth::user()->role }}</span>.</p>
                </div>
            </div>

            {{-- AREA STATISTIK (Hanya untuk Admin & Pimpinan) --}}
            @if(Auth::user()->role == 'admin' || Auth::user()->role == 'pimpinan')
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    {{-- CARD 1: Total User (Biru) --}}
                    <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-blue-600">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-blue-600 text-white mr-4">
                                {{-- Ikon User --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-blue-600">Total Pengguna</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalUser ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- CARD 2: Surat Masuk (Hijau) --}}
                    <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-green-600">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-green-600 text-white mr-4">
                                {{-- Ikon Surat Masuk (Panah Bawah) --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-green-600">Arsip Surat Masuk</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalSuratMasuk ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- CARD 3: Surat Keluar (Kuning/Oranye) --}}
                    <div class="bg-yellow-50 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-yellow-600">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-yellow-600 text-white mr-4">
                                {{-- Ikon Surat Keluar (Panah Atas) --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-yellow-600">Arsip Surat Keluar</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalSuratKeluar ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- CARD 4: Total Kategori (Ungu) --}}
                    <div class="bg-purple-50 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-purple-600">
                        <div class="p-6 flex items-center">
                            <div class="p-3 rounded-full bg-purple-600 text-white mr-4">
                                {{-- Ikon Tag/Kategori --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-purple-600">Kategori Surat</p>
                                <p class="text-3xl font-bold text-gray-800">{{ $totalKategori ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                </div>

            @else
                {{-- TAMPILAN UNTUK PETUGAS BIASA --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold mb-4">Statistik Anda</h3>
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-600 inline-block">
                             <p class="text-sm text-blue-600">Total Arsip yang Anda Upload</p>
                             <p class="text-3xl font-bold">{{ $myTotalArsip ?? 0 }}</p>
                        </div>
                        <div class="mt-6">
                             <a href="{{ route('arsip.create') }}" class="bg-blue-900 text-white px-4 py-2 rounded-md font-bold hover:bg-blue-800">
                                + Upload Arsip Baru Sekarang
                             </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>