<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    // 1. Tampilkan Halaman Koleksi Saya
    public function index()
    {
        $collections = Collection::where('user_id', auth()->id())
                        ->with('book')
                        ->latest()
                        ->paginate(12);

        return view('collections.index', compact('collections'));
    }

    // 2. Proses Tambah/Hapus (Toggle) via AJAX
    public function toggle($bookId)
    {
        $userId = auth()->id();

        // Cek apakah sudah ada
        $collection = Collection::where('user_id', $userId)
                        ->where('book_id', $bookId)
                        ->first();

        if ($collection) {
            // Jika ada, Hapus (Un-bookmark)
            $collection->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari koleksi']);
        } else {
            // Jika tidak ada, Tambah (Bookmark)
            Collection::create([
                'user_id' => $userId,
                'book_id' => $bookId
            ]);
            return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke koleksi']);
        }
    }
}