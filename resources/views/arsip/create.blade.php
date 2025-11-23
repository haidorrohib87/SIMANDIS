<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('arsip.index') }}" class="text-blue-900 hover:underline">Arsip Naskah</a> > Upload Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-bold mb-6 text-blue-900">Form Upload Arsip Naskah Dinas</h3>

                    {{-- PERHATIKAN: enctype="multipart/form-data" WAJIB ADA untuk upload file --}}
                    <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            {{-- Nomor Surat --}}
                            <div>
                                <label for="nomor_surat" class="block text-sm font-bold mb-2 text-gray-700">Nomor Surat</label>
                                <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Contoh: 001/TU/2024" required>
                                @error('nomor_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Tanggal Surat --}}
                            <div>
                                <label for="tanggal_surat" class="block text-sm font-bold mb-2 text-gray-700">Tanggal Surat</label>
                                <input type="date" name="tanggal_surat" id="tanggal_surat" value="{{ old('tanggal_surat') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                @error('tanggal_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Judul / Perihal --}}
                        <div class="mb-4">
                            <label for="judul" class="block text-sm font-bold mb-2 text-gray-700">Judul / Perihal Surat</label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" placeholder="Contoh: Undangan Rapat Koordinasi..." required>
                            @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            {{-- Tipe Surat (Masuk/Keluar) --}}
                            <div>
                                <label for="tipe_surat" class="block text-sm font-bold mb-2 text-gray-700">Tipe Surat</label>
                                <select name="tipe_surat" id="tipe_surat" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="Masuk" {{ old('tipe_surat') == 'Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                                    <option value="Keluar" {{ old('tipe_surat') == 'Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                                </select>
                                @error('tipe_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Kategori Surat --}}
                            <div>
                                <label for="kategori_id" class="block text-sm font-bold mb-2 text-gray-700">Kategori</label>
                                <select name="kategori_id" id="kategori_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    {{-- Nanti kita loop data kategori dari database di sini --}}
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- FILE UPLOAD (PENTING) --}}
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <label for="file_surat" class="block text-sm font-bold mb-2 text-blue-900">File Scan Surat (PDF)</label>
                            <input type="file" name="file_surat" id="file_surat" accept=".pdf" class="w-full text-sm text-gray-500
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-md file:border-0
                              file:text-sm file:font-semibold
                              file:bg-blue-900 file:text-white
                              hover:file:bg-blue-800" required>
                            <p class="text-xs text-gray-500 mt-1">Hanya menerima file PDF. Maksimal ukuran 2MB.</p>
                            @error('file_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Deskripsi / Ringkasan --}}
                        <div class="mb-6">
                            <label for="deskripsi" class="block text-sm font-bold mb-2 text-gray-700">Deskripsi / Ringkasan (Opsional)</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('deskripsi') }}</textarea>
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="flex justify-end">
                            <a href="{{ route('arsip.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">Batal</a>
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow-lg flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                Upload Arsip
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>