<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Arsip Naskah Dinas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Pesan Sukses (muncul kalau habis nambah/edit/hapus) --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- HEADER & PENCARIAN --}}
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
                        <h3 class="text-lg font-bold text-blue-900">Daftar Semua Arsip</h3>
                        
                        <div class="flex space-x-2 w-full md:w-auto">
                            {{-- Form Pencarian Sederhana --}}
                            <form action="{{ route('arsip.index') }}" method="GET" class="flex w-full md:w-auto">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor atau judul..." class="w-full md:w-64 border-gray-300 rounded-l-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 text-sm">
                                <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-4 rounded-r-md text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                      </svg>
                                </button>
                            </form>

                            {{-- Tombol Tambah (Hanya untuk Admin & Petugas) --}}
                            {{-- Kita pakai @can atau cek role manual. Di sini kita anggap Petugas/Admin bisa --}}
                            <a href="{{ route('arsip.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-sm flex items-center text-sm whitespace-nowrap">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                  </svg>
                                Upload Baru
                            </a>
                        </div>
                    </div>

                    {{-- TABEL DATA ARSIP --}}
                    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                        <table class="min-w-full bg-white">
                            <thead class="bg-blue-50 border-b border-blue-100">
                                <tr>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">No. Surat & Tanggal</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-blue-900 uppercase tracking-wider">Judul / Perihal</th>
                                    <th class="py-3 px-4 text-center text-xs font-bold text-blue-900 uppercase tracking-wider">Kategori & Tipe</th>
                                    <th class="py-3 px-4 text-center text-xs font-bold text-blue-900 uppercase tracking-wider">Pengupload</th>
                                    <th class="py-3 px-4 text-center text-xs font-bold text-blue-900 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($arsips as $arsip)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    {{-- Kolom 1: Nomor & Tanggal --}}
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $arsip->nomor_surat }}</div>
                                        {{-- Format tanggal jadi lebih Indonesia --}}
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ \Carbon\Carbon::parse($arsip->tanggal_surat)->isoFormat('D MMMM Y') }}
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom 2: Judul & Deskripsi Singkat --}}
                                    <td class="py-4 px-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $arsip->judul }}</div>
                                        @if($arsip->deskripsi)
                                            {{-- Batasi deskripsi biar gak kepanjangan --}}
                                            <div class="text-xs text-gray-500 mt-1 truncate max-w-xs" title="{{ $arsip->deskripsi }}">
                                                {{ Str::limit($arsip->deskripsi, 50) }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Kolom 3: Kategori & Tipe --}}
                                    <td class="py-4 px-4 text-center">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 mb-1">
                                            {{ $arsip->kategori->nama_kategori }}
                                        </span>
                                        <br>
                                        {{-- Badge Tipe Surat --}}
                                        @if($arsip->tipe_surat == 'Masuk')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                ↓ Surat Masuk
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                ↑ Surat Keluar
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 4: Pengupload --}}
                                    <td class="py-4 px-4 text-center text-sm text-gray-500">
                                        {{ $arsip->user->name }}
                                        <div class="text-xs text-gray-400" title="{{ $arsip->created_at }}">
                                            {{ $arsip->created_at->diffForHumans() }}
                                        </div>
                                    </td>

                                    {{-- Kolom 5: Aksi --}}
                                    <td class="py-4 px-4 text-center whitespace-nowrap text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            {{-- Tombol Lihat PDF (Nanti kita aktifkan linknya) --}}
                                            <a href="{{ route('arsip.viewPdf', $arsip->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 p-2 rounded-full hover:bg-blue-100" title="Lihat File PDF" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                  </svg>
                                            </a>

                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('arsip.edit', $arsip->id) }}" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 p-2 rounded-full hover:bg-yellow-100" title="Edit Arsip">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                  </svg>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus arsip ini secara permanen? File PDF juga akan dihapus.');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-full hover:bg-red-100" title="Hapus Arsip">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                      </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                {{-- Tampilan jika tidak ada data --}}
                                <tr>
                                    <td colspan="5" class="text-center py-8">
                                        <div class="flex flex-col items-center justify-center text-gray-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                              </svg>
                                            <p class="text-lg font-medium">Belum ada arsip yang diupload.</p>
                                            <p class="text-sm mt-2">Klik tombol "Upload Baru" untuk menambahkan arsip.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Links --}}
                    <div class="mt-6">
                        {{ $arsips->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>