<?php

namespace App\Livewire;

use Exception;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\ValidationException;


#[Layout('layouts.app')]
class UserManagement extends Component
{
    public $users;
    public $roles;
    public $permissions;

    public $editingUser = null;

    // Propriétés du formulaire d'édition
    #[Rule('array')]
    public $selectedRoles = [];

    #[Rule('array')]
    public $selectedPermissions = [];

    // Propriétés pour l'ajout d'un nouvel utilisateur
    #[Rule('required|string|max:255')]
    public $newUserName;

    #[Rule('required|string|email|max:255|unique:users,email')]
    public $newUserEmail;

    #[Rule('required|string|min:8')]
    public $newUserPassword;

    #[Rule('required|string|min:8|same:newUserPassword')]
    public $newUserPasswordConfirmation;

    public function mount()
    {
        // Seuls les utilisateurs avec la permission "manage users" peuvent accéder
        if (Gate::denies('manage users')) {
            abort(403, 'Accès non autorisé.');
        }
        /* if (!Auth::user()->can('manage users')) {
            abort(403, 'Accès non autorisé.');
        } */

        $this->loadUsers();
        $this->roles = Role::all();
        $this->permissions = Permission::all();
    }

    /**
     * Charge la liste des utilisateurs.
     */
    public function loadUsers()
    {
        $this->users = User::with('roles', 'permissions')->get();
    }

    /**
     * Ouvre la fenêtre d'édition pour un utilisateur donné.
     * @param int $userId
     */
    public function editUser($userId)
    {
        $this->editingUser = User::with('roles', 'permissions')->findOrFail($userId);
        $this->selectedRoles = $this->editingUser->roles->pluck('name')->toArray();
        $this->selectedPermissions = $this->editingUser->permissions->pluck('name')->toArray();
    }

    /**
     * Ferme la fenêtre d'édition.
     */
    public function cancelEdit()
    {
        $this->editingUser = null;
        $this->reset(['selectedRoles', 'selectedPermissions']);
    }

    /**
     * Met à jour les rôles et les permissions de l'utilisateur.
     */
    public function updateRolesAndPermissions()
    {
        $this->validate();

        $this->editingUser->syncRoles($this->selectedRoles);
        $this->editingUser->syncPermissions($this->selectedPermissions);

        // Recharger les utilisateurs pour refléter les changements
        $this->loadUsers();
        $this->cancelEdit();

        session()->flash('flashMessage', 'Rôles et permissions mis à jour avec succès !');
        session()->flash('flashMessageType', 'success');
    }

    /**
     * Ajoute un nouvel utilisateur.
     */
    public function addUser()
    {
        try {
            $this->validate([
                'newUserName' => 'required|string|max:255',
                'newUserEmail' => 'required|string|email|max:255|unique:users,email',
                'newUserPassword' => 'required|string|min:8',
                'newUserPasswordConfirmation' => 'required|string|min:8|same:newUserPassword',
            ]);

            $user = User::create([
                'name' => $this->newUserName,
                'email' => $this->newUserEmail,
                'password' => Hash::make($this->newUserPassword),
            ]);

            // Assigner le rôle 'member' par défaut
            $user->assignRole('member');

            $this->loadUsers();

            // Réinitialiser les champs du formulaire
            $this->reset(['newUserName', 'newUserEmail', 'newUserPassword', 'newUserPasswordConfirmation']);

            session()->flash('flashMessage', 'Utilisateur ajouté avec succès !');
            session()->flash('flashMessageType', 'success');
        } catch (ValidationException $e) {
            $this->setFlashMessage('Erreur de validation. Veuillez vérifier les informations.', 'error');
            throw $e;
        } catch (\Exception $e) {
            $this->setFlashMessage("Une erreur est survenue lors de la création de l'utilisateur.", 'error');
        }
    }

    /**
     * Définit un message flash à afficher dans la vue.
     */
    protected function setFlashMessage($message, $type)
    {
        session()->flash('flashMessage', $message);
        session()->flash('flashMessageType', $type);
    }

    public function render()
    {
        return view('livewire.user-management');
    }

}
