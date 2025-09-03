<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Une catégorie a plusieurs livres (relation 1-N)
    public function books()
    {
        return $this->hasMany(Book::class);
    }
    
}
