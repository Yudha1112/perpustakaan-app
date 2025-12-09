<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight">
            {{ __('Katalog Perpustakaan') }}
        </h2>
    </x-slot>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <section aria-label="Berita Utama dan Fitur" class="relative group">
                <div class="relative w-full aspect-[21/9] md:h-[22rem] rounded-2xl overflow-hidden shadow-2xl ring-1 ring-gray-900/5">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900"></div>
                    <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
                    <div class="relative z-10 flex flex-col items-center justify-center h-full px-8 text-center space-y-4">
                        <h2 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight">Selamat Datang di <span class="text-yellow-400">Perpustakaan Digital</span></h2>
                        <p class="text-blue-100 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed">Akses ribuan koleksi buku fisik dan digital untuk menunjang kegiatan akademik Anda.</p>
                    </div>
                </div>
            </section>

            @auth
                @if(isset($readingHistory) && $readingHistory->count() > 0)
                <section>
                    <div class="flex items-center gap-2 mb-4 px-1">
                        <div class="p-1.5 bg-yellow-100 text-yellow-700 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Lanjutkan Membaca</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($readingHistory as $history)
                            <div class="bg-white border border-gray-100 rounded-xl p-3 shadow-sm hover:shadow-md transition flex gap-3 items-center group cursor-pointer"
                                 onclick="openPdfViewer('{{ asset('storage/' . $history->book->file_path) }}', {{ $history->book->id }})">
                                <div class="w-12 h-16 flex-shrink-0 bg-gray-200 rounded overflow-hidden shadow-sm relative">
                                    @if($history->book->cover_image)
                                        <img src="{{ asset('storage/' . $history->book->cover_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-blue-50 text-blue-300 text-[10px]">No Cover</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-900 text-sm truncate group-hover:text-blue-600 transition">{{ $history->book->title }}</h4>
                                    <p class="text-[10px] text-gray-500">Terakhir: {{ \Carbon\Carbon::parse($history->last_read_at)->diffForHumans() }}</p>
                                    <span class="text-[10px] text-blue-600 font-semibold mt-1 inline-block">Lanjut Baca &rarr;</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
                @endif
            @endauth

            <section id="katalog" class="scroll-mt-24">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                        <div class="space-y-1">
                            <h3 class="text-2xl font-bold text-gray-900 flex items-center gap-3">Koleksi Pustaka</h3>
                            <p class="text-gray-500 text-sm">Menampilkan <span class="font-bold text-gray-900">{{ $availableBooks->total() }}</span> judul buku</p>
                        </div>
                        <form action="{{ route('catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                            <div class="relative min-w-[200px]">
                                <select name="category" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-3 rounded-xl border-gray-300 bg-gray-50 text-gray-900 focus:ring-2 focus:ring-blue-500 transition-shadow text-sm font-medium">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="relative flex-1 lg:min-w-[320px]">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul..." class="w-full pl-4 pr-4 py-3 rounded-xl border-gray-300 bg-gray-50 text-gray-900 focus:ring-2 focus:ring-blue-500 transition-shadow text-sm">
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <section aria-label="Daftar Buku">
                @if($availableBooks->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    @foreach ($availableBooks as $book)
                        <article class="group relative bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-100 dark:border-gray-700 flex flex-col overflow-hidden">
                            
                            <div class="aspect-[2/3] relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                                @if($book->file_path)
                                    <span class="absolute top-2 right-2 z-10 inline-flex items-center gap-1 bg-yellow-400 text-yellow-900 text-[10px] font-extrabold px-2 py-1 rounded shadow-md">E-BOOK</span>
                                @endif

                                @auth
                                    @php
                                        // Cek apakah buku ini sudah dikoleksi user
                                        $isCollected = \App\Models\Collection::where('user_id', auth()->id())->where('book_id', $book->id)->exists();
                                    @endphp
                                    <button onclick="toggleCollection(this, {{ $book->id }})" 
                                            class="absolute top-2 left-2 z-20 p-2 rounded-full shadow-md transition-all duration-300 {{ $isCollected ? 'bg-red-500 text-white' : 'bg-white/80 text-gray-400 hover:bg-red-50 hover:text-red-500' }}"
                                            title="{{ $isCollected ? 'Hapus dari Koleksi' : 'Simpan ke Koleksi' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                @endauth

                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full bg-gradient-to-b from-blue-50 to-indigo-100 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center p-4">
                                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 text-center">{{ $book->title }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 flex-1 flex flex-col">
                                <div class="text-xs font-medium text-blue-600 dark:text-blue-400 mb-1 truncate">{{ $book->author }}</div>
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white leading-tight mb-3 line-clamp-2" title="{{ $book->title }}">{{ $book->title }}</h4>
                                
                                <div class="space-y-2 mt-auto relative z-20">
                                    @if($book->file_path)
                                        <button onclick="openPdfViewer('{{ asset('storage/' . $book->file_path) }}', {{ $book->id }})" 
                                        class="flex w-full items-center justify-center gap-2 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Baca Online
                                        </button>
                                    @endif

                                    <div class="w-full py-2 rounded-lg text-xs font-bold text-center border cursor-default {{ $book->stock > 0 ? 'bg-green-50 text-green-700 border-green-200 dark:bg-green-900/20 dark:text-green-400 dark:border-green-800' : 'bg-gray-100 text-gray-500 border-gray-200 dark:bg-gray-700 dark:text-gray-400' }}">
                                        {{ $book->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                    <div class="mt-10">{{ $availableBooks->withQueryString()->links() }}</div>
                @else
                    <div class="bg-white rounded-2xl shadow-sm p-12 text-center border border-gray-200">
                        <p class="text-gray-500">Buku tidak ditemukan.</p>
                    </div>
                @endif
            </section>

            @if(isset($loanHistory) && $loanHistory->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-blue-100 mt-10">
                <div class="px-6 py-5 border-b border-gray-100 bg-blue-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-blue-900">Riwayat Peminjaman Buku Fisik</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Judul Buku</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($loanHistory as $loan)
                                <tr class="hover:bg-blue-50/50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $loan->book->title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 border border-gray-200">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>

    <div id="pdf-modal" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/90 backdrop-blur-md transition-opacity opacity-0" id="modal-backdrop" onclick="closePdfViewer()"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-2 sm:p-4 text-center">
                <div id="modal-panel" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-5xl h-[90vh] flex flex-col scale-95 opacity-0 duration-300 border border-gray-200">
                    
                    <div class="bg-white px-4 py-3 border-b border-gray-200 flex justify-between items-center shadow-sm z-20">
                        <div class="flex items-center gap-3">
                            <h3 class="text-base font-bold text-gray-900 leading-none">Baca Online</h3>
                        </div>
                        <button type="button" onclick="closePdfViewer()" class="p-2 rounded-full bg-gray-100 text-gray-500 hover:text-red-600 hover:bg-red-50 transition">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="flex-1 bg-gray-200 relative overflow-hidden">
                        <iframe id="pdf-frame" src="" class="w-full h-full border-0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPdfViewer(url, bookId) {
            // 1. Catat History via AJAX (Menggunakan Fetch API)
            if(bookId) {
                // Pastikan meta csrf-token ada di layout
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                
                if(csrfToken) {
                    fetch(`/books/${bookId}/read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken.content,
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        if(response.ok) {
                            console.log('Reading history recorded');
                        } else {
                            console.error('Failed to record history');
                        }
                    })
                    .catch(error => console.error('Error:', error));
                } else {
                    console.warn('CSRF token not found. History not recorded.');
                }
            }

            // 2. Buka Modal PDF (Animasi Halus)
            const modal = document.getElementById('pdf-modal');
            const backdrop = document.getElementById('modal-backdrop');
            const panel = document.getElementById('modal-panel');
            const frame = document.getElementById('pdf-frame');
            
            frame.src = url + "#toolbar=0&navpanes=0&scrollbar=0&view=FitH";
            modal.classList.remove('hidden');
            
            setTimeout(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95');
                panel.classList.add('opacity-100', 'scale-100');
            }, 10);
            
            document.body.style.overflow = 'hidden'; // Disable scroll background
        }

        function closePdfViewer() {
            const modal = document.getElementById('pdf-modal');
            const backdrop = document.getElementById('modal-backdrop');
            const panel = document.getElementById('modal-panel');
            const frame = document.getElementById('pdf-frame');
            
            backdrop.classList.add('opacity-0');
            panel.classList.remove('opacity-100', 'scale-100');
            panel.classList.add('opacity-0', 'scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                frame.src = ''; // Reset iframe src
            }, 300);
            
            document.body.style.overflow = 'auto'; // Enable scroll background
        }

        // Fungsi Toggle Favorit / Koleksi
        function toggleCollection(btn, bookId) {
            // Mencegah klik tembus ke card (biar gak ngebuka detail kalau ada link lain)
            event.stopPropagation();

            fetch(`/collections/${bookId}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'added') {
                    // Ubah jadi Merah (Favorit)
                    btn.classList.remove('bg-white/80', 'text-gray-400', 'hover:bg-red-50', 'hover:text-red-500');
                    btn.classList.add('bg-red-500', 'text-white');
                    btn.title = "Hapus dari Favorit";
                } else {
                    // Ubah jadi Abu-abu (Batal Favorit)
                    btn.classList.remove('bg-red-500', 'text-white');
                    btn.classList.add('bg-white/80', 'text-gray-400', 'hover:bg-red-50', 'hover:text-red-500');
                    btn.title = "Tambah ke Favorit";
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</x-app-layout>