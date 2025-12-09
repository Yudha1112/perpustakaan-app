<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight">{{ __('Edit Data Buku') }}</h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                <div class="p-8 text-gray-900">
                    
                    <header class="mb-8 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-800">Edit Informasi: {{ $book->title }}</h2>
                        <p class="mt-1 text-sm text-gray-500">Perbarui detail buku di bawah ini.</p>
                    </header>

                    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            
                            <div class="md:col-span-1">
                                <x-input-label for="cover" :value="__('Sampul Buku (Cover)')" />
                                
                                @if($book->cover_image)
                                    <div class="mt-2 mb-4 relative group">
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Current Cover" class="w-full h-auto rounded-lg shadow-md object-cover aspect-[2/3] border border-gray-200">
                                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition rounded-lg">
                                            <p class="text-white text-xs font-bold">Cover Saat Ini</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="mt-2 mb-4 flex items-center justify-center h-48 bg-gray-100 rounded-lg text-gray-400 border-2 border-dashed border-gray-200">
                                        <span class="text-sm font-medium">Belum ada sampul</span>
                                    </div>
                                @endif

                                <div class="mt-2">
                                    <label class="block w-full">
                                        <span class="sr-only">Choose profile photo</span>
                                        <input type="file" id="cover" name="cover" accept="image/png, image/jpeg, image/jpg" class="block w-full text-sm text-gray-500
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-full file:border-0
                                          file:text-xs file:font-semibold
                                          file:bg-blue-50 file:text-blue-700
                                          hover:file:bg-blue-100 cursor-pointer
                                        "/>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-2 text-center">Upload baru untuk mengganti. Maks 2MB.</p>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('cover')" />
                            </div>

                            <div class="md:col-span-2 space-y-5">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="book_code" :value="__('Kode Buku (Unik)')" />
                                        <x-text-input id="book_code" name="book_code" type="text" class="mt-1 block w-full bg-yellow-50 border-yellow-200 focus:border-yellow-400 focus:ring-yellow-400" :value="old('book_code', $book->book_code)" required placeholder="Contoh: BK-001" />
                                        <x-input-error class="mt-2" :messages="$errors->get('book_code')" />
                                    </div>

                                    <div>
                                        <x-input-label for="category_id" :value="__('Kategori Buku')" />
                                        <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                            <option value="" disabled>-- Pilih Kategori --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                                    </div>
                                </div>

                                <div>
                                    <x-input-label for="title" :value="__('Judul Buku')" />
                                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $book->title)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                                </div>

                                <div>
                                    <x-input-label for="author" :value="__('Penulis')" />
                                    <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="old('author', $book->author)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('author')" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="publication_year" :value="__('Tahun')" />
                                        <x-text-input id="publication_year" name="publication_year" type="number" class="mt-1 block w-full" :value="old('publication_year', $book->publication_year)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('publication_year')" />
                                    </div>
                                    <div>
                                        <x-input-label for="isbn" :value="__('ISBN')" />
                                        <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full" :value="old('isbn', $book->isbn)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('isbn')" />
                                    </div>
                                </div>
                                
                                <div>
                                    <x-input-label for="stock" :value="__('Jumlah Stok')" />
                                    <x-text-input id="stock" name="stock" type="number" class="mt-1 block w-full" :value="old('stock', $book->stock)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                                </div>

                                <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                                    <x-input-label for="file" :value="__('File E-Book (PDF)')" class="mb-2" />
                                    
                                    @if($book->file_path)
                                        <div class="flex items-center justify-between bg-white p-2 rounded border border-blue-200 mb-3">
                                            <div class="flex items-center text-sm text-blue-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                <span class="font-medium">File PDF Tersedia</span>
                                            </div>
                                            <a href="{{ asset('storage/' . $book->file_path) }}" target="_blank" class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-800 px-2 py-1 rounded font-bold transition">Lihat</a>
                                        </div>
                                    @endif

                                    <input id="file" name="file" type="file" accept="application/pdf" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-md file:border-0
                                        file:text-xs file:font-bold
                                        file:bg-blue-100 file:text-blue-700
                                        hover:file:bg-blue-200 cursor-pointer" />
                                    <p class="mt-1 text-xs text-gray-500">Upload file baru untuk mengganti file lama.</p>
                                    <x-input-error class="mt-2" :messages="$errors->get('file')" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-900 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-800 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-md">
                                {{ __('Simpan Perubahan') }}
                            </button>

                            <a href="{{ route('books.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 hover:underline">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>