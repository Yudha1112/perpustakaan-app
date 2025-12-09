<?php

namespace App\Models;

// app/Models/Loan.php

use App\Models\Book;
use App\Models\User; // Pastikan import User
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount'
    ];

    // Relasi Loan (milik) ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Loan (milik) ke Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
