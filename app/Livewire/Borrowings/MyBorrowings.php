<?php

namespace App\Livewire\Borrowings;

use App\Models\Setting;
use Livewire\Component;
use App\Models\Borrowing;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;


#[Layout('layouts.app')]
class MyBorrowings extends Component
{
    use WithPagination;

    public $search = '';

    public $borrowingId;
    public $showReturnModal = false;

    // Verifier la permission pour afficher la page
    public function mount()
    {
        Gate::authorize('manage borrowings');
        //Gate::authorize('manage borrowings');
    }

    /**
     * Calcule la pénalité pour un emprunt en retard.
     */
    public function getPenalty($dueDate)
    {
        $dueDate = \Carbon\Carbon::parse($dueDate);
        $now = \Carbon\Carbon::now();
        if ($now->gt($dueDate)) {
            $daysDelayed = $now->diffInDays($dueDate);
            return $daysDelayed; // jour(s) de retard
        }
        return 0;
    }

    // Afficher le modal de retour
    public function showReturnConfirmation($id)
    {
        $this->borrowingId = $id;
        $this->showReturnModal = true;
    }

    // Rendre le livre
    public function returnBook()
    {
        //Gate::authorize('manage borrowings');
        $borrowing = Borrowing::find($this->borrowingId);
        // S'assurer que l'utilisateur connecté est bien le propriétaire de l'emprunt
        if ($borrowing->member_id !== Auth::id()) {
            session()->flash('error', 'Vous n\'êtes pas autorisé à retourner ce livre.');
            return;
        }

        // Vérifier si le retour est en retard et appliquer la pénalité
        if ($borrowing->due_date->lessThan(now())) {
            $member = $borrowing->member;
            $penalty_duration = Setting::where('key', 'penalty_duration')->value('value') ?? 7; // Durée de pénalité par défaut : 7 jours
            $member->user->update(['is_penalized' => true, 'penalized_until' => \Carbon\Carbon::now()->addDays($penalty_duration)]); // Vous pouvez définir un rôle 'penalized' dans la table users

            // Envoi de l'e-mail de notification
            // $member->user->notify(new PenaltyNotification($penalty_duration));

            session()->flash('message', 'Livre retourné avec succès. Membre mis en pénalité pour ' . $penalty_duration . ' jours.');
            ToastMagic::success("Success!", 'Livre retourné avec succès. Membre mis en pénalité pour ' . $penalty_duration . ' jours.');
        }

        if ($borrowing) {
            $borrowing->update(['returned_at' => now()]);
            $book = $borrowing->book;
            // Incrémenter la quantité de livres disponibles
            $book->increment('quantity');
            $this->showReturnModal = false;
            session()->flash('success', 'Livre rendu avec succès.');
            // Supprimer l'enregistrement de l'emprunt
            //$borrowing->delete();
        } else {
            session()->flash('error', 'Erreur lors du retour du livre.');
        }

    }

     /**
     * Réinitialise les filtres de recherche et de pagination.
     */
    public function resetFilters()
    {
        $this->reset(['search']);
    }


    public function render()
    {
        $borrowings = Borrowing::query()
            ->with(['member', 'book'])
            ->where('member_id', Auth::id()) // Filtrer uniquement les emprunts de l'utilisateur connecté
            ->whereNull('returned_at')
            ->when($this->search, function ($query) {
                $query->whereHas('book', function ($subQuery) {
                    $subQuery->where('title', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10);
        /* $borrowings =  Borrowing::where('member_id', Auth::id())
        ->whereNull('returned_at')
        ->paginate(10); */
        $history = Borrowing::query()
            ->with(['member', 'book'])
            ->where('member_id', Auth::id()) // Filtrer uniquement les emprunts de l'utilisateur connecté
            ->whereNotNull('returned_at')
            ->when($this->search, function ($query) {
                $query->whereHas('book', function ($subQuery) {
                    $subQuery->where('title', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'historyPage');
        // $history = Borrowing::where('member_id', Auth::id())
        // ->whereNotNull('returned_at')
        // ->paginate(10, ['*'], 'historyPage');
        //dd($borrowings, $history);
        return view('livewire.borrowings.my-borrowings', [
            'borrowings' => $borrowings,
            'history' => $history,
        ]);
    }

}
