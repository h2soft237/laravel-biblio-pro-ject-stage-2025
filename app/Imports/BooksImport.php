<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class BooksImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Vérifier que le titre et l'ISBN sont présents pour éviter les erreurs
        if (!isset($row['title']) || !isset($row['isbn'])) {
            return null;
        }

        // Gérer les auteurs (créer s'ils n'existent pas)
        $authors = collect(explode(',', $row['authors']))->map(function ($authorName) {
            return Author::firstOrCreate(['name' => trim($authorName)]);
        });

        // Gérer la catégorie
        $category = Category::firstOrCreate(['name' => trim($row['category'])]);

        // Créer le livre
        $book = new Book([
            'title' => $row['title'],
            'isbn' => $row['isbn'],
            'published_year' => $row['published_year'],
            'category_id' => $category->id,
        ]);

        // Enregistrer le livre avant de synchroniser les auteurs
        $book->save();

        // Synchroniser les auteurs
        $book->authors()->sync($authors->pluck('id'));

        return $book;
    }

    
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'isbn' => 'required|string|unique:books,isbn',
            'published_year' => 'nullable|integer|min:1900|max:' . (int)date('Y'),
            'authors' => 'required|string',
            'category' => 'required|string',
        ];
    }

}
