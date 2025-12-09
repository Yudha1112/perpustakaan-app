<?php

namespace App\Http\Controllers; // <--- BARIS INI YANG SEBELUMNYA HILANG

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon; 

class LoanController extends Controller
{
    // Menampilkan daftar semua peminjaman (Admin)
    public function index()
    {
        // 1. Cek status jatuh tempo
        $this->checkOverdueLoans();

        // 2. Ambil data peminjaman
        $loans = Loan::with('user', 'book')->orderBy('loan_date', 'desc')->get();

        // 3. AMBIL DATA UNTUK DROPDOWN (TAMBAHAN BARU)
        // Ambil user yang role-nya 'member'
        $users = User::where('role', 'member')->orderBy('name', 'asc')->get();
        
        // Ambil buku yang stoknya masih ada (> 0)
        $books = Book::where('stock', '>', 0)->orderBy('title', 'asc')->get();

        // Kirim semua variabel ke view
        return view('admin.loans.index', compact('loans', 'users', 'books'));
    }

    // Memproses Peminjaman Buku Baru
    public function borrow(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id', // Pastikan Anggota ada
            'book_id' => 'required|exists:books,id', // Pastikan Buku ada
        ]);

        $book = Book::find($request->book_id);

        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku ini sedang kosong.');
        }

        // Tentukan tanggal peminjaman dan jatuh tempo (misalnya 7 hari)
        $loanDate = Carbon::now();
        $dueDate = $loanDate->copy()->addDays(7);

        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'borrowed',
        ]);

        // Kurangi stok buku
        $book->decrement('stock');

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    // Memproses Pengembalian Buku
    public function returnBook(Loan $loan)
    {
        // Cek apakah buku sudah dikembalikan sebelumnya
        if ($loan->status == 'returned') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        // Hitung Denda
        $dueDate = \Carbon\Carbon::parse($loan->due_date);
        $returnDate = now();
        $fineAmount = 0;
        $dendaPerHari = 1000; // Rp 1.000 per hari

        // Jika tanggal kembali lebih besar dari jatuh tempo (Terlambat)
        if ($returnDate->gt($dueDate)) {
            $daysLate = $returnDate->diffInDays($dueDate);
            $fineAmount = $daysLate * $dendaPerHari;
        }

        // Update Data Peminjaman
        $loan->update([
            'status' => 'returned',
            'return_date' => $returnDate,
            'fine_amount' => $fineAmount, // Simpan denda
        ]);

        // Kembalikan Stok Buku (+1)
        $loan->book->increment('stock');

        $message = 'Buku berhasil dikembalikan.';
        if ($fineAmount > 0) {
            $message .= ' Terlambat ' . $daysLate . ' hari. Denda: Rp ' . number_format($fineAmount, 0, ',', '.');
        }

        return redirect()->back()->with('success', $message);
    }

    // Fungsi internal untuk mengupdate status buku yang jatuh tempo
    protected function checkOverdueLoans()
    {
        // Update semua pinjaman yang statusnya 'borrowed' dan sudah melewati 'due_date'
        Loan::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);
    }

    // ... method lainnya ...

    // Method Perpanjang Peminjaman
    public function extend(Loan $loan)
    {
        // Hanya bisa diperpanjang jika statusnya belum 'returned'
        if ($loan->status === 'returned') {
            return back()->with('error', 'Buku sudah dikembalikan, tidak bisa diperpanjang.');
        }

        // Tambah 3 Hari dari tanggal jatuh tempo saat ini
        // Anda bisa ganti addDays(7) jika ingin seminggu
        $newDueDate = Carbon::parse($loan->due_date)->addDays(3);
        
        $loan->update([
            'due_date' => $newDueDate,
            // Jika sebelumnya overdue, kembalikan status ke borrowed karena waktunya nambah
            'status' => 'borrowed', 
        ]);

        return redirect()->route('loans.index')->with('success', 'Masa peminjaman berhasil diperpanjang 3 hari.');
    }
}
