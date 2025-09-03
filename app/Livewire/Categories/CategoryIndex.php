<?php

namespace App\Livewire\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class CategoryIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    public $categoryToDelete;
    public $showDeleteModal = false;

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
        $query = Category::when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        });

        return view('livewire.categories.category-index', [
            'categories' => $query->paginate(10),
        ]);
    }

    public function confirmDelete(Category $category)
    {
        $this->categoryToDelete = $category;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->categoryToDelete) {
            $this->categoryToDelete->delete();
            session()->flash('message', 'Catégorie supprimée avec succès!');
            ToastMagic::success("Success!", 'Catégorie supprimée avec succès!');

            $this->showDeleteModal = false;
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->categoryToDelete = null;
    }

}
