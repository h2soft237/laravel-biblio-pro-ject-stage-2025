<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'address', 'phone_number',
    ];

    // Un membre appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un membre a plusieurs emprunts
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
    
}
