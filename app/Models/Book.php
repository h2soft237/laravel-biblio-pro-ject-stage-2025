<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'isbn', 'published_year', 'cover_image', 'category_id',
    ];

    // Un livre appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un livre a plusieurs auteurs (relation N-N)
    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    // Un livre peut être emprunté plusieurs fois
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
    
}
