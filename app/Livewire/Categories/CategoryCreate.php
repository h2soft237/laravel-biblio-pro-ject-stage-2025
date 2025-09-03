<?php

namespace App\Livewire\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Layout;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class CategoryCreate extends Component
{
    public Category $category;
    public $isEditing = false;

    #[Rule('required|min:3|unique:categories,name,' . '{category?->id}')]
    public $name;

    public function mount(Category $category)
    {
        if ($category->exists) {
            $this->isEditing = true;
            $this->category = $category;
            $this->name = $category->name;
        } else {
            $this->category = new Category();
        }
    }

    public function save()
    {
        $this->validate();

        $this->category->fill([
            'name' => $this->name,
        ])->save();

        session()->flash('message', 'Catégorie ' . ($this->isEditing ? 'mise à jour' : 'créée') . ' avec succès!');
        ToastMagic::success("Success!", 'Catégorie ' . ($this->isEditing ? 'mise à jour' : 'créée') . ' avec succès!');

        return redirect()->route('categories.index');
    }

    public function render()
    {
        return view('livewire.categories.category-create');
    }

}
