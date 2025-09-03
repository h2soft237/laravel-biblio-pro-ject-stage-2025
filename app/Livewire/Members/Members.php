<?php

// Fichier: app/Livewire/Members.php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Gate;

class Members extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Validate('required|string')]
    public $name = '';
    #[Validate('required|email')]
    public $email = '';
    public $memberId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        Gate::authorize('manage members');
    }

    public function render()
    {
        $members = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->paginate(10);
        return view('livewire.members', ['members' => $members]);
    }

    public function edit($id)
    {
        $member = User::findOrFail($id);
        $this->memberId = $member->id;
        $this->name = $member->name;
        $this->email = $member->email;
        $this->resetValidation();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $this->memberId,
        ]);

        $member = User::findOrFail($this->memberId);
        $member->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);
        session()->flash('success', 'Membre mis à jour avec succès.');
        $this->reset(['name', 'email', 'memberId']);
    }

    public function delete($id)
    {
        User::destroy($id);
        session()->flash('success', 'Membre supprimé avec succès.');
    }
    
}
