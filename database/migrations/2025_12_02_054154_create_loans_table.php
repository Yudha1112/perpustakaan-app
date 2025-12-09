<?php

// database/migrations/..._create_loans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Kunci asing ke tabel users (Anggota yang meminjam)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Kunci asing ke tabel books (Buku yang dipinjam)
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');

            $table->date('loan_date'); // Tanggal Peminjaman
            $table->date('due_date');  // Tanggal Jatuh Tempo
            $table->date('return_date')->nullable(); // Tanggal Pengembalian (nullable)

            // Status Peminjaman: 'borrowed', 'returned', 'overdue', 'lost'
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};