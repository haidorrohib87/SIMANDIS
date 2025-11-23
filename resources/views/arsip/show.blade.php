<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('arsip.index') }}" class="text-blue-900 hover:underline">Arsip Naskah</a> > Lihat File
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Judul Dokumen --}}
                    <div class="mb-4 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-blue-900">{{ $arsip->judul }}</h3>
                            <p class="text-sm text-gray-600">Nomor Surat: {{ $arsip->nomor_surat }}</p>
                        </div>
                        {{-- Tombol Download Manual (Jaga-jaga) --}}
                        <a href="{{ Storage::url($arsip->file_path) }}" download class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded inline-flex items-center text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                              </svg>
                            Download
                        </a>
                    </div>
                    <div class="border-2 border-gray-200 rounded-lg overflow-hidden" style="height: 800px;">
                        <iframe src="{{ Storage::url($arsip->file_path) }}" width="100%" height="100%" style="border: none;">
                            <a href="{{ Storage::url($arsip->file_path) }}" class="text-blue-600 hover:underline">download file di sini</a>.
                        </iframe>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>