<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah Kode ke Tabel Books
        Schema::table('books', function (Blueprint $table) {
            $table->string('book_code')->unique()->nullable()->after('id'); 
            // Contoh: B001, B002
        });

        // Tambah Kode ke Tabel Users (Anggota)
        Schema::table('users', function (Blueprint $table) {
            $table->string('member_code')->unique()->nullable()->after('id');
            // Contoh: M001, A005
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('book_code');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('member_code');
        });
    }
};
