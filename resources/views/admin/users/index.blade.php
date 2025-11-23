<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola User (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Alert Pesan Sukses --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- HEADER & TOMBOL TAMBAH --}}
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Daftar Pengguna Sistem</h3>
                        
                        {{-- Tombol Tambah User --}}
                        <a href="{{ route('admin.users.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow-sm flex items-center text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                              </svg>
                            Tambah User Baru
                        </a>
                    </div>

                    {{-- TABEL DATA USER --}}
                    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Email</th>
                                    <th class="py-3 px-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Role (Akses)</th>
                                    <th class="py-3 px-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 font-light">
                                @forelse ($users as $index => $user)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    {{-- Kolom No (Pakai penomoran pagination) --}}
                                    <td class="py-4 px-4 whitespace-nowrap text-center font-medium">
                                        {{ $users->firstItem() + $index }}
                                    </td>
                                    
                                    {{-- Kolom Nama --}}
                                    <td class="py-4 px-4">
                                        <span class="font-semibold text-gray-800">{{ $user->name }}</span>
                                        {{-- Tandai kalau ini akun sendiri --}}
                                        @if(Auth::id() == $user->id)
                                            <span class="text-xs text-blue-600 ml-1 font-bold">(Saya)</span>
                                        @endif
                                    </td>

                                    {{-- Kolom Email --}}
                                    <td class="py-4 px-4 text-gray-600">
                                        {{ $user->email }}
                                    </td>

                                    {{-- Kolom Role (Pakai Badge Warna-warni) --}}
                                    <td class="py-4 px-4 text-center">
                                        @php
                                            // Logika warna badge berdasarkan role
                                            $roleClass = match($user->role) {
                                                'admin' => 'bg-red-100 text-red-800 border-red-200',
                                                'petugas' => 'bg-green-100 text-green-800 border-green-200',
                                                'pimpinan' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                default => 'bg-gray-100 text-gray-800 border-gray-200',
                                            };
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $roleClass }} uppercase">
                                            {{ $user->role }}
                                        </span>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="py-4 px-4 text-center whitespace-nowrap text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 p-2 rounded-full hover:bg-yellow-100" title="Edit User">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                  </svg>
                                            </a>

                                            {{-- Tombol Hapus (Jangan tampilkan kalau ini akun admin sendiri) --}}
                                            @if(Auth::id() != $user->id)
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}? Tindakan ini tidak bisa dibatalkan.');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 p-2 rounded-full hover:bg-red-100" title="Hapus User">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- Placeholder biar rapi kalo gak ada tombol hapus --}}
                                                <span class="p-2 inline-block w-9 h-9"></span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                {{-- Tampilan jika tidak ada data --}}
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-500">
                                        Tidak ada data user yang ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Links --}}
                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>