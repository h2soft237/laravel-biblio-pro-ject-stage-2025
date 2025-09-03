<?php

namespace App\Livewire\Authors;

use App\Models\Author;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Layout;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class AuthorCreate extends Component
{
    public Author $author;
    public $isEditing = false;

    #[Rule('required|min:3')]
    public $name;

    public $biography;

    public function mount(Author $author)
    {
        if ($author->exists) {
            $this->isEditing = true;
            $this->author = $author;
            $this->name = $author->name;
            $this->biography = $author->biography;
        } else {
            $this->author = new Author();
        }
    }

    public function save()
    {
        $this->validate();

        $this->author->fill([
            'name' => $this->name,
            'biography' => $this->biography,
        ])->save();

        session()->flash('message', 'Auteur ' . ($this->isEditing ? 'mis à jour' : 'créé') . ' avec succès!');
        ToastMagic::success("Success!", 'Auteur ' . ($this->isEditing ? 'mis à jour' : 'créé') . ' avec succès!');
        return redirect()->route('authors.index');
    }

    public function render()
    {
        return view('livewire.authors.author-create');
    }

}
