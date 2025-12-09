<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-900 leading-tight">
            {{ __('Tambah Buku Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                <div class="p-8 text-gray-900">
                    
                    <header class="mb-8 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-bold text-gray-800">Informasi Buku</h2>
                        <p class="mt-1 text-sm text-gray-500">Masukkan detail lengkap buku baru yang akan ditambahkan ke koleksi.</p>
                    </header>

                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            
                            <div class="md:col-span-1">
                                <x-input-label for="cover" :value="__('Sampul Buku (Cover)')" />
                                <div class="mt-2 flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-10 hover:bg-gray-50 transition bg-white">
                                    <div class="text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                        </svg>
                                        <div class="mt-4 flex text-sm leading-6 text-gray-600 justify-center">
                                            <label for="cover" class="relative cursor-pointer rounded-md bg-white font-semibold text-blue-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 hover:text-blue-500">
                                                <span>Upload gambar</span>
                                                <input id="cover" name="cover" type="file" class="sr-only" accept="image/png, image/jpeg, image/jpg">
                                            </label>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG maks 2MB</p>
                                    </div>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('cover')" />
                            </div>

                            <div class="md:col-span-2 space-y-5">
                                
                                <div>
                                    <x-input-label for="book_code" :value="__('Kode Buku (Unik)')" />
                                    <x-text-input id="book_code" name="book_code" type="text" class="mt-1 block w-full bg-yellow-50 border-yellow-200 focus:border-yellow-400 focus:ring-yellow-400" :value="old('book_code')" required autofocus placeholder="Contoh: BK-001" />
                                    <x-input-error class="mt-2" :messages="$errors->get('book_code')" />
                                </div>

                                <div>
                                    <x-input-label for="category_id" :value="__('Kategori Buku')" />
                                    <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" required>
                                        <option value="" disabled selected>-- Pilih Kategori --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                                </div>

                                <div>
                                    <x-input-label for="title" :value="__('Judul Buku')" />
                                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required placeholder="Contoh: Laskar Pelangi" />
                                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                                </div>

                                <div>
                                    <x-input-label for="author" :value="__('Penulis / Pengarang')" />
                                    <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="old('author')" required placeholder="Contoh: Andrea Hirata" />
                                    <x-input-error class="mt-2" :messages="$errors->get('author')" />
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="publication_year" :value="__('Tahun Terbit')" />
                                        <x-text-input id="publication_year" name="publication_year" type="number" min="1900" max="{{ date('Y') + 1 }}" class="mt-1 block w-full" :value="old('publication_year')" required placeholder="2005" />
                                        <x-input-error class="mt-2" :messages="$errors->get('publication_year')" />
                                    </div>
                                    <div>
                                        <x-input-label for="isbn" :value="__('Nomor ISBN')" />
                                        <x-text-input id="isbn" name="isbn" type="text" class="mt-1 block w-full" :value="old('isbn')" required placeholder="978-602-..." />
                                        <x-input-error class="mt-2" :messages="$errors->get('isbn')" />
                                    </div>
                                </div>
                                
                                <div>
                                    <x-input-label for="stock" :value="__('Jumlah Stok')" />
                                    <x-text-input id="stock" name="stock" type="number" min="0" class="mt-1 block w-full" :value="old('stock', 1)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                                </div>

                                <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                                    <x-input-label for="file" :value="__('File E-Book (PDF)')" class="mb-2" />
                                    <input id="file" name="file" type="file" accept="application/pdf" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-md file:border-0
                                        file:text-xs file:font-bold
                                        file:bg-blue-100 file:text-blue-700
                                        hover:file:bg-blue-200 cursor-pointer" />
                                    <p class="mt-1 text-xs text-gray-500">Opsional. Format PDF, Maksimal 10MB.</p>
                                    <x-input-error class="mt-2" :messages="$errors->get('file')" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-900 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-blue-800 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-md">
                                {{ __('Simpan Buku') }}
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