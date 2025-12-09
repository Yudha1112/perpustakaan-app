<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-blue-900 leading-tight">
                {{ __('Detail Buku') }}
            </h2>
            <a href="{{ route('books.index') }}" class="text-sm text-gray-600 hover:text-blue-900 flex items-center gap-1 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                <div class="p-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        
                        <div class="md:col-span-1 flex flex-col items-center">
                            <div class="w-full aspect-[2/3] bg-gray-100 rounded-lg shadow-md overflow-hidden relative mb-6">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="absolute inset-0 w-full h-full object-cover">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-800 to-blue-600 flex flex-col items-center justify-center p-4 text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white/50 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span class="text-white font-bold text-sm leading-tight">{{ $book->title }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="w-full text-center p-3 rounded-lg border {{ $book->stock > 0 ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' }}">
                                <span class="block text-xs font-bold uppercase tracking-wider">Status Stok</span>
                                <span class="block text-xl font-extrabold mt-1">
                                    {{ $book->stock > 0 ? $book->stock . ' Tersedia' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <div>
                                <h1 class="text-3xl font-extrabold text-gray-900 leading-tight mb-2">{{ $book->title }}</h1>
                                <p class="text-lg text-blue-600 font-medium mb-6">Penulis: {{ $book->author }}</p>

                                <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 mb-8">
                                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 border-b pb-2">Informasi Pustaka</h3>
                                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Tahun Terbit</dt>
                                            <dd class="mt-1 text-sm font-bold text-gray-900">{{ $book->publication_year }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Nomor ISBN</dt>
                                            <dd class="mt-1 text-sm font-bold text-gray-900 font-mono">{{ $book->isbn }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Versi E-Book</dt>
                                            <dd class="mt-1">
                                                @if($book->file_path)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-blue-400" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                                        Tersedia (PDF)
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Tidak Tersedia
                                                    </span>
                                                @endif
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Terakhir Diupdate</dt>
                                            <dd class="mt-1 text-sm text-gray-900">{{ $book->updated_at->format('d M Y, H:i') }}</dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('books.edit', $book) }}" class="inline-flex items-center px-5 py-2.5 bg-yellow-500 border border-transparent rounded-lg font-bold text-xs text-blue-900 uppercase tracking-widest hover:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit Data
                                    </a>

                                    @if($book->file_path)
                                        <a href="{{ asset('storage/' . $book->file_path) }}" target="_blank" class="inline-flex items-center px-5 py-2.5 bg-blue-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            Baca E-Book
                                        </a>
                                    @endif

                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus buku ini? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-white border border-red-300 rounded-lg font-bold text-xs text-red-700 uppercase tracking-widest hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus Buku
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>