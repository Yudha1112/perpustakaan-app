<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight">
            {{ __('Koleksi Saya') }}
        </h2>
    </x-slot>

    <x-slot name="head">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex items-center gap-3">
                <div class="p-3 bg-red-100 text-red-600 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Buku Favorit</h3>
                    <p class="text-gray-500">Daftar buku yang Anda simpan untuk dibaca nanti.</p>
                </div>
            </div>

            @if($collections->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    @foreach ($collections as $item)
                        <div class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden relative">
                            <button onclick="toggleCollection(this, {{ $item->book->id }}); this.closest('.group').remove();" 
                                    class="absolute top-2 right-2 z-20 p-1.5 bg-red-500 text-white rounded-full shadow-md hover:bg-red-600 transition"
                                    title="Hapus dari Koleksi">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <div class="aspect-[2/3] relative bg-gray-100">
                                @if($item->book->cover_image)
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-blue-50 text-blue-300 text-xs">No Cover</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h4 class="font-bold text-gray-900 text-sm line-clamp-2 mb-2">{{ $item->book->title }}</h4>
                                <p class="text-xs text-gray-500 mb-3">{{ $item->book->author }}</p>
                                
                                @if($item->book->file_path)
                                    <a href="{{ asset('storage/' . $item->book->file_path) }}" target="_blank" class="block w-full py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-center rounded text-xs font-bold transition">
                                        Baca Sekarang
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $collections->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm p-12 text-center border border-gray-100">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Belum ada koleksi</h3>
                    <p class="text-gray-500 mt-1 mb-6">Anda belum menyimpan buku apapun ke daftar favorit.</p>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-lg hover:bg-blue-700 transition">
                        Jelajahi Katalog
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleCollection(btn, bookId) {
            fetch(`/collections/${bookId}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });
        }
    </script>
</x-app-layout>