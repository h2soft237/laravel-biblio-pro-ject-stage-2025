<div>
    <h1 class="text-3xl font-bold mb-6">Emprunts en cours</h1>

    @if (session()->has('message'))
        <div class="alert alert-success alert-message">{{ session('message') }}</div>
    @endif

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="input-group" style="width: 50%;">
            <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Rechercher un emprunt par livre ou membre...">
        </div>
    </div>

    @if($borrowings->count())
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Emprunté par</th>
                    <th>Date d'emprunt</th>
                    <th>Date d'échéance</th>
                    <th>Statut</th>
                    <th>Penalisé jusqu'au</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                <tr class="{{ $this->isLate($borrowing) ? 'table-danger' : '' }}">
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->member->user->name }}</td>
                    <td>{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                    <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                    <td>
                        @if($this->isLate($borrowing))
                            <span class="badge bg-danger">En Retard</span>
                        @else
                            <span class="badge bg-success">En cours</span>
                        @endif
                    </td>
                    <td>
                        @if ($borrowing->penalized_until)
                            <span class="text-danger">{{ $borrowing->penalized_until }}</span>
                        @endif
                    </td>
                    <td>
                        <button wire:click="returnBook({{ $borrowing->id }})" class="btn btn-sm btn-success">Retourner</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $borrowings->links() }}
    @else
        <div class="alert alert-info">Aucun emprunt en cours.</div>
    @endif
</div>
