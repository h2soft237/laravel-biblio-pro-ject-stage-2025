<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'member_id', 'borrowed_at', 'due_date', 'returned_at',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // Un emprunt appartient à un livre
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Un emprunt appartient à un membre
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    
}
