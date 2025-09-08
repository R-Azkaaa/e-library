<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'borrower_name',
        'borrower_id',
        'book_id',
        'phone',
        'borrowed_at',
        'due_at',
        'returned_at',
        'status',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        // relasi ke tabel users lewat borrower_id
        return $this->belongsTo(User::class, 'borrower_id');
    }
}
