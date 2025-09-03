<?php

namespace App\Livewire\Borrowings;

use App\Models\Book;
use App\Models\Setting;
use Livewire\Component;
use App\Models\Borrowing;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;
use Devrabiul\ToastMagic\Facades\ToastMagic;


#[Layout('layouts.app')]
class BorrowingIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';


     // Verifier la permission pour afficher la page
    public function mount()
    {
        Gate::authorize('manage borrowings');
        //Gate::authorize('manage borrowings');
    }


    public function render()
    {
        $query = Borrowing::with(['book', 'member.user'])
            ->whereNull('returned_at')
            ->when($this->search, function ($query) {
                $query->whereHas('book', function ($subQuery) {
                    $subQuery->where('title', 'like', '%' . $this->search . '%');
                })->orWhereHas('member.user', function ($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                             ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('due_date');

        return view('livewire.borrowings.borrowing-index', [
            'borrowings' => $query->paginate(10),
        ]);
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

     /**
     * Réinitialise les filtres de recherche et de pagination.
     */
    public function resetFilters()
    {
        $this->reset(['search']);
    }

    public function returnBook(Borrowing $borrowing)
    {
        $borrowing->update(['returned_at' => now()]);
        //$borrowing = Borrowing::findOrFail($borrowingId);
        $book = Book::findOrFail($borrowing->book_id);
        // Incrémenter la quantité de livres disponibles
        $book->increment('quantity');
        // Vérifier si le retour est en retard et appliquer la pénalité
        if ($borrowing->due_date->lessThan(now())) {
            $member = $borrowing->member;
            $penalty_duration = Setting::where('key', 'penalty_duration')->value('value') ?? 7; // Durée de pénalité par défaut : 7 jours
            $member->user->update(['is_penalized' => true, 'penalized_until' => \Carbon\Carbon::now()->addDays($penalty_duration)]); // Vous pouvez définir un rôle 'penalized' dans la table users

            // Envoi de l'e-mail de notification
            // $member->user->notify(new PenaltyNotification($penalty_duration));

            session()->flash('message', 'Livre retourné avec succès. Membre mis en pénalité pour ' . $penalty_duration . ' jours.');
            ToastMagic::success("Success!", 'Livre retourné avec succès. Membre mis en pénalité pour ' . $penalty_duration . ' jours.');

        } else {
            session()->flash('message', 'Livre retourné avec succès!');
            ToastMagic::success("Success!", 'Livre retourné avec succès!');
        }

        // Supprimer l'enregistrement d'emprunt
        //$borrowing->delete();

    }


    public function isLate(Borrowing $borrowing)
    {
        return $borrowing->due_date->lessThan(now()) && is_null($borrowing->returned_at);
    }

}
