<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{-- Breadcrumb navigasi --}}
            <a href="{{ route('arsip.index') }}" class="text-blue-900 hover:underline">Arsip Naskah</a> > Edit Arsip
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-bold mb-6 text-blue-900">Edit Arsip: {{ $arsip->nomor_surat }}</h3>

                    {{-- PERHATIKAN: Action ke Rute Update, dan tetap butuh enctype buat file --}}
                    <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- WAJIB ADA untuk proses update --}}

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            {{-- Nomor Surat (Pre-filled) --}}
                            <div>
                                <label for="nomor_surat" class="block text-sm font-bold mb-2 text-gray-700">Nomor Surat</label>
                                {{-- Perhatikan cara pakai old() dan data dari database --}}
                                <input type="text" name="nomor_surat" id="nomor_surat" value="{{ old('nomor_surat', $arsip->nomor_surat) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                @error('nomor_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Tanggal Surat (Pre-filled) --}}
                            <div>
                                <label for="tanggal_surat" class="block text-sm font-bold mb-2 text-gray-700">Tanggal Surat</label>
                                <input type="date" name="tanggal_surat" id="tanggal_surat" value="{{ old('tanggal_surat', $arsip->tanggal_surat) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                @error('tanggal_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Judul / Perihal (Pre-filled) --}}
                        <div class="mb-4">
                            <label for="judul" class="block text-sm font-bold mb-2 text-gray-700">Judul / Perihal Surat</label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul', $arsip->judul) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                            @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            {{-- Tipe Surat (Dropdown Pre-selected) --}}
                            <div>
                                <label for="tipe_surat" class="block text-sm font-bold mb-2 text-gray-700">Tipe Surat</label>
                                <select name="tipe_surat" id="tipe_surat" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                    <option value="Masuk" {{ old('tipe_surat', $arsip->tipe_surat) == 'Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                                    <option value="Keluar" {{ old('tipe_surat', $arsip->tipe_surat) == 'Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                                </select>
                                @error('tipe_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Kategori Surat (Dropdown Pre-selected) --}}
                            <div>
                                <label for="kategori_id" class="block text-sm font-bold mb-2 text-gray-700">Kategori</label>
                                <select name="kategori_id" id="kategori_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" required>
                                    {{-- Kita loop data kategori yang dikirim dari controller --}}
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id', $arsip->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- FILE UPLOAD (BEDA DENGAN CREATE) --}}
                        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <label for="file_surat" class="block text-sm font-bold mb-2 text-yellow-900">Ganti File Scan Surat (Opsional)</label>
                            
                            {{-- Informasi file saat ini --}}
                            <div class="text-sm text-gray-600 mb-3">
                                File saat ini: 
                                {{-- Nanti kita ganti ini jadi link download beneran --}}
                                <a href="#" class="text-blue-600 hover:underline font-medium" target="_blank">
                                    Lihat PDF
                                </a>
                            </div>

                            <input type="file" name="file_surat" id="file_surat" accept=".pdf" class="w-full text-sm text-gray-500
                              file:mr-4 file:py-2 file:px-4
                              file:rounded-md file:border-0
                              file:text-sm file:font-semibold
                              file:bg-yellow-600 file:text-white
                              hover:file:bg-yellow-700">
                            <p class="text-xs text-gray-500 mt-1 font-medium">Biarkan kosong jika tidak ingin mengganti file PDF yang sudah ada.</p>
                            @error('file_surat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Deskripsi / Ringkasan (Pre-filled) --}}
                        <div class="mb-6">
                            <label for="deskripsi" class="block text-sm font-bold mb-2 text-gray-700">Deskripsi / Ringkasan (Opsional)</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">{{ old('deskripsi', $arsip->deskripsi) }}</textarea>
                        </div>

                        {{-- Tombol Submit & Batal --}}
                        <div class="flex justify-end">
                            <a href="{{ route('arsip.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">Batal</a>
                            <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded shadow-lg">
                                Update Arsip
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>