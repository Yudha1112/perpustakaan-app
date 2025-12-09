<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_add_cover_image_to_books_table.php

    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // Menambahkan kolom 'cover_image' setelah kolom 'isbn'
            // Kolom ini boleh kosong (nullable)
            $table->string('cover_image')->nullable()->after('isbn');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });
    }
};
