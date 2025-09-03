<?php

namespace App\Livewire\Members;

use App\Models\Member;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class MemberIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    public $memberToDelete;
    public $showDeleteModal = false;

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
        $query = Member::with('user')
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                             ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            });

        return view('livewire.members.member-index', [
            'members' => $query->paginate(10),
        ]);
    }

    public function confirmDelete(Member $member)
    {
        $this->memberToDelete = $member;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->memberToDelete) {
            $this->memberToDelete->user->delete(); // Supprime l'utilisateur associé, ce qui supprime le membre via cascade
            session()->flash('message', 'Membre supprimé avec succès!');
            ToastMagic::success("Success!", 'Membre supprimé avec succès!');
            $this->showDeleteModal = false;
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->memberToDelete = null;
    }

}
