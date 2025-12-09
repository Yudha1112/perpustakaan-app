<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingHistory extends Model
{
    protected $fillable = ['user_id', 'book_id', 'last_read_at'];

    // Relasi ke Buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
