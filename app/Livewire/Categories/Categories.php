<?php

// Fichier: app/Livewire/Categories.php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Gate;

class Categories extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Validate('required|string|unique:categories,name')]
    public $name = '';
    public $categoryId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        Gate::authorize('manage categories');
    }

    public function render()
    {
        $categories = Category::where('name', 'like', '%' . $this->search . '%')->paginate(10);
        return view('livewire.categories', ['categories' => $categories]);
    }

    public function create()
    {
        $this->validate();
        Category::create(['name' => $this->name]);
        session()->flash('success', 'Catégorie ajoutée avec succès.');
        $this->reset(['name']);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->resetValidation();
    }

    public function update()
    {
        $this->validate(['name' => 'required|string|unique:categories,name,' . $this->categoryId]);
        $category = Category::findOrFail($this->categoryId);
        $category->update(['name' => $this->name]);
        session()->flash('success', 'Catégorie mise à jour avec succès.');
        $this->reset(['name', 'categoryId']);
    }

    public function delete($id)
    {
        Category::destroy($id);
        session()->flash('success', 'Catégorie supprimée avec succès.');
    }
    
}
