<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;

#[Layout('layouts.app')]
class Settings extends Component
{
    #[Rule('required|numeric|min:1')]
    public $loan_duration;

    #[Rule('required|numeric|min:1')]
    public $max_books;

    #[Rule('required|numeric|min:1')]
    public $penalty_duration;

    public function mount()
    {
         // Seuls les utilisateurs avec la permission "manage settings" peuvent accéder
        if (Gate::denies('manage settings')) {
            abort(403, 'Accès non autorisé.');
        }
        $this->loan_duration = Setting::where('key', 'loan_duration')->value('value') ?? 14;
        $this->max_books = Setting::where('key', 'max_books')->value('value') ?? 3;
        $this->penalty_duration = Setting::where('key', 'penalty_duration')->value('value') ?? 7;
    }

    public function save()
    {
        $this->validate();

        Setting::updateOrCreate(['key' => 'loan_duration'], ['value' => $this->loan_duration]);
        Setting::updateOrCreate(['key' => 'max_books'], ['value' => $this->max_books]);
        Setting::updateOrCreate(['key' => 'penalty_duration'], ['value' => $this->penalty_duration]);

        session()->flash('message', 'Paramètres mis à jour avec succès!');
        ToastMagic::success("Success!", 'Paramètres mis à jour avec succès!');
    }

    public function render()
    {
        return view('livewire.settings');
    }

}
