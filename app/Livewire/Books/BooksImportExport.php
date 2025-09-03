<?php

namespace App\Livewire\Books;

use Livewire\Component;
use App\Exports\BooksExport;
use App\Imports\BooksImport;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;


#[Layout('layouts.app')]
class BooksImportExport extends Component
{
    use WithFileUploads;

    #[Rule('required|mimes:xls,xlsx,csv|max:10240')]
    public $file;
    public $message = '';
    public $isSuccess = false;

    public function importBooks()
    {
        Gate::authorize('manage books');

        try {
            $this->validate();
            Excel::import(new BooksImport, $this->file);
            $this->isSuccess = true;
            $this->message = "Livres importés avec succès !";
        } catch (\Exception $e) {
            $this->isSuccess = false;
            $this->message = "Erreur lors de l'importation: " . $e->getMessage();
        }
    }

    public function exportBooks()
    {
        Gate::authorize('manage books');
        return Excel::download(new BooksExport, 'books.xlsx');
    }

    public function render()
    {
        return view('livewire.books.books-import-export');
    }

}
