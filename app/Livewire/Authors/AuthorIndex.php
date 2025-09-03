<?php

namespace App\Livewire\Authors;

use App\Models\Author;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class AuthorIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    public $authorToDelete;
    public $showDeleteModal = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        Gate::authorize('manage authors');
    }

    public function render()
    {
        $query = Author::when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        });

        return view('livewire.authors.author-index', [
            'authors' => $query->paginate(10),
        ]);
    }

    public function confirmDelete(Author $author)
    {
        $this->authorToDelete = $author;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->authorToDelete) {
            $this->authorToDelete->delete();
            session()->flash('message', 'Auteur supprimé avec succès!');
            ToastMagic::success("Success!", 'Auteur supprimé avec succès!');

            $this->showDeleteModal = false;
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->authorToDelete = null;
    }

}
