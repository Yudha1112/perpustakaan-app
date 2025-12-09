<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CollectionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. ROUTE HALAMAN UTAMA (ROOT)
Route::get('/', function () {
    // Jika user sudah login, langsung arahkan sesuai role
    if (auth()->check()) {
        return auth()->user()->role === 'admin' 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('catalog');
    }
    // Jika belum login, tampilkan halaman Welcome
    return view('welcome');
});

// 2. LOGIC DASHBOARD REDIRECT (Bawaan Breeze)
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin' 
        ? redirect()->route('admin.dashboard') 
        : redirect()->route('catalog');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. ROUTE MEMBER & UMUM (Perlu Login)
Route::middleware('auth')->group(function () {
    
    // Halaman Katalog
    Route::get('/catalog', [BookController::class, 'catalog'])->name('catalog');
    
    // [PENTING] Route untuk Mencatat Riwayat Baca (AJAX)
    // Tanpa ini, fitur "Riwayat Baca" tidak akan jalan
    Route::post('/books/{id}/read', [BookController::class, 'trackRead'])->name('books.track');

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ROUTE KOLEKSI
    Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
    Route::post('/collections/{book}/toggle', [CollectionController::class, 'toggle'])->name('collections.toggle');
});

// 4. ROUTE KHUSUS ADMIN
Route::middleware(['auth', 'is.admin'])->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/', function () {
        // 1. Statistik Dasar (Card Atas)
        $totalBooks = \App\Models\Book::count();
        $totalMembers = \App\Models\User::where('role', 'member')->count();
        $activeLoans = \App\Models\Loan::where('status', 'borrowed')->count(); // Sedang dipinjam
        $returnedLoans = \App\Models\Loan::where('status', 'returned')->count(); // Sudah kembali

        // 2. Statistik Buku Terpopuler (Tabel Kanan)
        $popularBooks = \App\Models\Book::withCount('loans')
                            ->orderBy('loans_count', 'desc')
                            ->take(5)
                            ->get();

        // 3. Data Grafik Peminjaman Bulanan (Line Chart) - 6 Bulan Terakhir
        $monthlyLoans = \App\Models\Loan::selectRaw('MONTH(loan_date) as month, COUNT(*) as count')
            ->where('loan_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');
        
        // Format label bulan (Jan, Feb, Mar...)
        $months = [];
        $loanCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthNum = $date->month;
            $months[] = $date->format('M'); // Label: Jan, Feb
            $loanCounts[] = $monthlyLoans[$monthNum] ?? 0; // Data count, default 0
        }

        // 4. Data Grafik Status Stok Buku (Doughnut Chart)
        $booksAvailable = \App\Models\Book::where('stock', '>', 0)->count();
        $booksOutOfStock = \App\Models\Book::where('stock', 0)->count();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalMembers', 'activeLoans', 'returnedLoans',
            'popularBooks', 'months', 'loanCounts', 'booksAvailable', 'booksOutOfStock'
        ));
    })->name('admin.dashboard');

    // CRUD Buku
    Route::resource('books', BookController::class); 

    // CRUD Peminjaman (Manual Routes untuk Custom Actions)
    Route::get('loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('loans/borrow', [LoanController::class, 'borrow'])->name('loans.borrow');
    Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    Route::post('loans/{loan}/extend', [LoanController::class, 'extend'])->name('loans.extend');

    // CRUD User/Anggota
    // Saya hapus 'except' agar Admin BISA tambah anggota baru secara manual
    Route::resource('users', UserController::class);

   
});

// Route auth bawaan (login, register, dll)
require __DIR__.'/auth.php';