<?php

namespace App\Models;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


    class Book extends Model
{
    // ...
    protected $fillable = [
        'book_code',
        'category_id',
        'title',
        'author',
        'publication_year',
        'isbn',
        'cover_image',
        'stock',
        'file_path',
    ];
    // ...

    // Relasi Book (memiliki banyak) ke Loan
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
