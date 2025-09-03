<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Borrowing;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Gate;


#[Layout('layouts.app')]
class Reports extends Component
{
    public $reportType = 'borrowed';
    public $startDate;
    public $endDate;
    public $data;

    public function mount()
    {
        Gate::authorize('manage reports');
        $this->generateReport();
    }

    public function generateReport()
    {
        $this->validate([
            'startDate' => 'nullable|date',
            'endDate' => 'nullable|date|after_or_equal:startDate',
        ]);

        $query = Borrowing::query();

        if ($this->startDate) {
            $query->whereDate('borrowed_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('borrowed_at', '<=', $this->endDate);
        }

        if ($this->reportType === 'borrowed') {
            $this->data = $query->with(['book', 'member'])
                ->orderBy('borrowed_at', 'desc')
                ->get();
        } elseif ($this->reportType === 'popular') {
            $this->data = $query->selectRaw('book_id, count(*) as total')
                ->groupBy('book_id')
                ->orderBy('total', 'desc')
                ->with('book')
                ->limit(10)
                ->get();
        } elseif ($this->reportType === 'overdue') {
            $this->data = $query->with(['book', 'member'])
                ->whereNull('returned_at')
                ->where('borrowed_at', '<', Carbon::now()->subDays(21)) // Exemple: 3 semaines
                ->orderBy('borrowed_at', 'asc')
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.reports');
    }

}
