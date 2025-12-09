<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * (ADMIN) Menampilkan daftar semua buku.
     */
    public function index()
    {
        // Gunakan paginate(10) agar fungsi ->total(), ->links() di view jalan
        $books = Book::orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.books.index', compact('books'));
    }

    /**
     * (ADMIN) Menampilkan form tambah buku.
     */
    public function create()
    {
        $categories = Category::all(); // Ambil semua kategori untuk dropdown
        return view('admin.books.create', compact('categories'));
    }

    /**
     * (ADMIN) Menyimpan buku baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (SATU KALI SAJA)
        $validated = $request->validate([
            'book_code' => 'required|string|unique:books,book_code|max:20', // Wajib unik
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'required|string|unique:books,isbn|max:20',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id', // Wajib pilih kategori
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi Cover
            'file' => 'nullable|file|mimes:pdf|max:10240', // Validasi PDF
        ]);

        // 2. Handle Upload Gambar Sampul
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
            $validated['cover_image'] = $coverPath;
        }

        // 3. Handle Upload File PDF
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('books', 'public');
            $validated['file_path'] = $filePath;
        }

        // 4. Simpan ke Database
        // Hapus input 'cover' dan 'file' dari array validated karena kita pakai 'cover_image' dan 'file_path'
        unset($validated['cover']);
        unset($validated['file']);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * (ADMIN) Menampilkan detail buku.
     */
    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    /**
     * (ADMIN) Menampilkan form edit buku.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * (ADMIN) Mengupdate data buku.
     */
    public function update(Request $request, Book $book)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            // Rule unique: abaikan ID buku ini sendiri saat update
            'book_code' => ['required', 'string', 'max:20', Rule::unique('books')->ignore($book->id)],
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => ['required', 'string', 'max:20', Rule::unique('books')->ignore($book->id)],
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // 2. Handle Upload Gambar Sampul Baru
        if ($request->hasFile('cover')) {
            // Hapus gambar lama jika ada
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
            $validated['cover_image'] = $coverPath;
        }

        // 3. Handle Upload File PDF Baru
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($book->file_path) {
                Storage::disk('public')->delete($book->file_path);
            }
            $filePath = $request->file('file')->store('books', 'public');
            $validated['file_path'] = $filePath;
        }

        // Hapus input file dari array validated agar tidak error saat update
        unset($validated['cover']);
        unset($validated['file']);

        // 4. Update Database
        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * (ADMIN) Menghapus buku.
     */
    public function destroy(Book $book)
    {
        // Hapus file gambar sampul jika ada
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // Hapus file PDF jika ada
        if ($book->file_path) {
            Storage::disk('public')->delete($book->file_path);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * (MEMBER) Menampilkan Katalog Buku & Riwayat Peminjaman User.
     */

    public function trackRead(Request $request, $id)
    {
        if (auth()->check()) {
            ReadingHistory::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'book_id' => $id
                ],
                [
                    'last_read_at' => now()
                ]
            );
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'guest']);
    }

    public function catalog(Request $request)
    {
        $query = Book::query();

        // Filter Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%')
                  ->orWhere('isbn', 'like', '%' . $request->search . '%');
            });
        }

        // Filter Kategori (Baru)
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $availableBooks = $query->orderBy('created_at', 'desc')->paginate(12);
        
        // Ambil semua kategori untuk filter
        $categories = Category::withCount('books')->get(); 

        // Loan History logic
        $loanHistory = [];
        if (auth()->check()) {
            $loanHistory = auth()->user()->loans()->with('book')->orderBy('loan_date', 'desc')->get();
        }

        if (auth()->check()) {
            $loanHistory = auth()->user()->loans()->with('book')->orderBy('loan_date', 'desc')->get();
            
            // Ambil 5 buku terakhir yang dibaca user
            $readingHistory = ReadingHistory::where('user_id', auth()->id())
                                ->with('book')
                                ->orderBy('last_read_at', 'desc')
                                ->take(5)
                                ->get();
        }

        return view('catalog', compact('availableBooks', 'categories', 'loanHistory', 'readingHistory'));
    }
}