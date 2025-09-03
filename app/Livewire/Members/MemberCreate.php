<?php

namespace App\Livewire\Members;

use App\Models\User;
use App\Models\Member;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Layout;
use Devrabiul\ToastMagic\Facades\ToastMagic;
//use Illuminate\Validation\Rule;


#[Layout('layouts.app')]
class MemberCreate extends Component
{
    public $member;
    public $isEditing = false;

    #[Rule('required|min:3')]
    public $name;

    #[Rule('required|email|unique:users,email')]
    public $email;

    #[Rule('nullable|min:10')]
    public $phone_number;

    #[Rule('nullable|min:5')]
    public $address;


    public function mount(Member $member)
    {
        if ($member->exists) {
            $this->isEditing = true;
            $this->member = $member;
            $this->name = $member->user->name;
            $this->email = $member->user->email;
            $this->phone_number = $member->phone_number;
            $this->address = $member->address;

            // Override unique rule for edit mode
            //$rules['email'] = 'required|email|unique:users,email,' . $member->user->id;
        } else {
            $this->member = new Member();
        }
    }

    public function save()
    {
        if (!$this->isEditing) {
            $this->validate();
        }else {
            $this->validate($this->editrules());
        }
        if ($this->isEditing) {
            $user = $this->member->user;
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);
            $this->member->update([
                'address' => $this->address,
                'phone_number' => $this->phone_number,
            ]);
            session()->flash('message', 'Membre mis à jour avec succès!');
            ToastMagic::success("Success!", 'Membre mis à jour avec succès!');

        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => bcrypt('password'), // Utiliser un mot de passe par défaut ou généré
                'role' => 'member',
            ]);
            $user->member()->create([
                'address' => $this->address,
                'phone_number' => $this->phone_number,
            ]);
            session()->flash('message', 'Membre créé avec succès!');
            ToastMagic::success("Success!", 'Membre créé avec succès!');
        }

        return redirect()->route('members.index');
    }

    public function render()
    {
        return view('livewire.members.member-create');
    }

    private function editrules()
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => [
                'required',
                'email',
                'unique:users,email,' . $this->member->user->id,
                //\Illuminate\Validation\Rule::unique('users', 'email')->ignore($this->member->user->id)
            ],
            'phone_number' => 'nullable|min:10',
            'address' => 'nullable|min:5',
        ];

        return $rules;
    }

}
