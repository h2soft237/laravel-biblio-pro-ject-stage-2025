<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Book;
use App\Models\Member;
use Livewire\Component;
use App\Models\Borrowing;
use Livewire\Attributes\Layout;


#[Layout('layouts.app')]
class Dashboard extends Component
{
    public $totalBooks;
    public $totalMembers;
    public $overdueLoans;
    public $activeBorrowings;
    public $mostBorrowedBooks;

    public function mount()
    {
        $this->totalBooks = Book::count();
        $this->totalMembers = Member::count();
        // Emprunts en retard (EMPRUNT)
        $this->overdueLoans = Borrowing::where('due_date', '<', Carbon::today())
            ->whereNull('returned_at')
            ->count();
        $this->activeBorrowings = Borrowing::whereNull('returned_at')->count();
        $this->mostBorrowedBooks = Borrowing::select('book_id')
            ->selectRaw('count(*) as total_borrowings')
            ->groupBy('book_id')
            ->orderBy('total_borrowings', 'desc')
            ->with('book')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }

}
