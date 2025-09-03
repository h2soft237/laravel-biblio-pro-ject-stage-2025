<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BooksExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Book::with('authors', 'category')->get()->map(function ($book) {
            return [
                'title' => $book->title,
                'isbn' => $book->isbn,
                'published_year' => $book->published_year,
                'authors' => $book->authors->pluck('name')->implode(','),
                'category' => $book->category->name ?? 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Titre',
            'ISBN',
            'Année de publication',
            'Auteurs',
            'Catégorie',
        ];
    }
}
