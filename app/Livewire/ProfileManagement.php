<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Validation\ValidationException;


#[Layout('layouts.app')]
class ProfileManagement extends Component
{
    use WithFileUploads;

    // Propriétés pour les informations du profil
    #[Rule('required|string|max:255')]
    public $name;

    #[Rule('required|string|email|max:255|unique:users,email')]
    public $email;

    // Propriété pour la photo de profil
    #[Rule('nullable|image|max:1024')] // 1MB Max
    public $photo;

    // Propriétés pour la mise à jour du mot de passe
    #[Rule('required|string|min:8')]
    public $current_password;

    #[Rule('required|string|min:8')]
    public $new_password;

    #[Rule('required|string|min:8|same:new_password')]
    public $new_password_confirmation;

    // Propriété pour le message flash
    public $flashMessage = '';
    public $flashMessageType = '';

    public function mount()
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Met à jour les informations du profil de l'utilisateur.
     */
    public function updateProfile()
    {
        try {
            // Règle d'email personnalisée pour ignorer l'utilisateur actuel
            $this->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            ]);

            $user = User::where('id', Auth::id())->first();
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            $this->setFlashMessage('Profil mis à jour avec succès !', 'success');
        } catch (ValidationException $e) {
            $this->setFlashMessage('Erreur de validation. Veuillez vérifier les informations.', 'error');
            throw $e;
        } catch (\Exception $e) {
            $this->setFlashMessage("Une erreur est survenue lors de la mise à jour du profil.", 'error');
        }
    }

    /**
     * Met à jour le mot de passe de l'utilisateur.
     */
    public function updatePassword()
    {
        try {
            $this->validate([
                'current_password' => 'required|string|min:8',
                'new_password' => 'required|string|min:8',
                'new_password_confirmation' => 'required|string|min:8|same:new_password',
            ]);

            if (!Hash::check($this->current_password, Auth::user()->password)) {
                $this->addError('current_password', 'Le mot de passe actuel est incorrect.');
                return;
            }

            $user = User::where('id', Auth::id())->first();
            $user->update([
                'password' => Hash::make($this->new_password),
            ]);

            $this->setFlashMessage('Mot de passe mis à jour avec succès !', 'success');

            // Réinitialiser les champs du mot de passe
            $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        } catch (ValidationException $e) {
            $this->setFlashMessage('Erreur de validation. Veuillez vérifier les informations.', 'error');
            throw $e;
        } catch (\Exception $e) {
            $this->setFlashMessage("Une erreur est survenue lors de la mise à jour du mot de passe.", 'error');
        }
    }

    /**
     * Sauvegarde l'image de profil.
     */
    public function savePhoto()
    {
        $this->validate(['photo' => 'required|image|max:1024']);

        $user = User::where('id', Auth::id());
        $path = $this->photo->store('photos', 'public');

        // Supprimer l'ancienne photo si elle existe
        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
        }

        // Mettre à jour l'utilisateur avec le nouveau chemin d'accès
        $user->forceFill([
            'profile_image' => $path,
        ])->save();

        $this->setFlashMessage('Photo de profil mise à jour avec succès !', 'success');
    }

    /**
     * Définit un message flash à afficher dans la vue.
     */
    protected function setFlashMessage($message, $type)
    {
        session()->flash('flashMessage', $message);
        session()->flash('flashMessageType', $type);
        ToastMagic::add($type, $message);
    }

    /**
     * Réinitialise les messages flash.
     */
    protected function resetFlashMessage()
    {
        session()->forget(['flashMessage', 'flashMessageType']);
    }

    public function render()
    {
        return view('livewire.profile-management');
    }
}
