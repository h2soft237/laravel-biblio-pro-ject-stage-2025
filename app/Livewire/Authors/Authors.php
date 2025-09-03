<?php

// Fichier: app/Livewire/Authors.php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Author;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Gate;

class Authors extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Validate('required|string|unique:authors,name')]
    public $name = '';
    public $authorId = null;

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
        $authors = Author::where('name', 'like', '%' . $this->search . '%')->paginate(10);
        return view('livewire.authors', ['authors' => $authors]);
    }

    public function create()
    {
        $this->validate();
        Author::create(['name' => $this->name]);
        session()->flash('success', 'Auteur ajouté avec succès.');
        $this->reset(['name']);
    }

    public function edit($id)
    {
        $author = Author::findOrFail($id);
        $this->authorId = $author->id;
        $this->name = $author->name;
        $this->resetValidation();
    }

    public function update()
    {
        $this->validate(['name' => 'required|string|unique:authors,name,' . $this->authorId]);
        $author = Author::findOrFail($this->authorId);
        $author->update(['name' => $this->name]);
        session()->flash('success', 'Auteur mis à jour avec succès.');
        $this->reset(['name', 'authorId']);
    }

    public function delete($id)
    {
        Author::destroy($id);
        session()->flash('success', 'Auteur supprimé avec succès.');
    }
    
}
