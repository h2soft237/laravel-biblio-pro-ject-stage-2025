<div>
    <h1 class="text-3xl font-bold mb-6">{{ __('messages.dashboard') }}</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total de Livres</div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $totalBooks }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Membres inscrits</div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $totalMembers }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Emprunts en cours</div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $activeBorrowings }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-header">Emprunts en Retard</div>
                <div class="card-body">
                    <h5 class="card-title text-center">{{ $overdueLoans }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Livres les plus empruntés</div>
                <div class="card-body">
                    @if($mostBorrowedBooks->count())
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Nombre d'emprunts</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mostBorrowedBooks as $borrowing)
                                    <tr>
                                        <td>{{ $borrowing->book->title }}</td>
                                        <td>{{ $borrowing->total_borrowings }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-info">Aucune donnée pour les livres les plus empruntés.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
