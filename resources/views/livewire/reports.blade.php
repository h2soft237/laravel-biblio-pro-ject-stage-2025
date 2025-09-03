<div>
    <h1 class="text-2xl font-bold mb-4">Manage Report</h1>
    <div class="card card-dark mb-4">
        <div class="card-header">
            <h3 class="text-2xl font-bold">
                Génération de Rapports
            </h3>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="generateReport">
                <div class="mb-3">
                    <label for="reportType" class="form-label">Type de rapport</label>
                    <select wire:model.live="reportType" id="reportType" class="form-control">
                        <option value="borrowed">Livres Empruntés</option>
                        <option value="popular">Livres Populaires</option>
                        <option value="overdue">Livres en Retard</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="startDate" class="form-label">Date de début</label>
                    <input type="date" wire:model.live="startDate" id="startDate" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="endDate" class="form-label">Date de fin</label>
                    <input type="date" wire:model.live="endDate" id="endDate" class="form-control">
                    @error('endDate') <span class="text-red-500 text-sm mt-2">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-lg btn-primary mt-2">
                    Générer le rapport
                </button>
            </form>
        </div>
    </div>

    <div class="card card-dark mb-4">
        <div class="card-header">
            <h3 class="text-2xl font-bold">
                Résultats du rapport
            </h3>
        </div>
        <div class="card-body">
            @if ($data)
                @if ($reportType === 'borrowed')
                    <table class="table-auto table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Titre du livre</th>
                                <th scope="col">Emprunté par</th>
                                <th scope="col">Date d'emprunt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                                    <td>{{ $borrowing->member->user->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Aucun emprunt trouvé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif ($reportType === 'popular')
                    <table class="table-auto table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Titre du livre</th>
                                <th scope="col">Nombre d'emprunts</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $item)
                                <tr>
                                    <td>{{ $item->book->title ?? 'N/A' }}</td>
                                    <td>{{ $item->total }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center">Aucun livre populaire trouvé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif ($reportType === 'overdue')
                    <table class="table-auto table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Titre du livre</th>
                                <th scope="col">Emprunté par</th>
                                <th scope="col">Date d'emprunt</th>
                                <th scope="col">Jours de retard</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                                    <td>{{ $borrowing->member->user->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->diffInDays(now()) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">Aucun livre en retard trouvé.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
                <div class="mt-4">
                    <a href="{{ route('reports.pdf', ['reportType' => $reportType, 'startDate' => $startDate, 'endDate' => $endDate]) }}" target="_blank" class="btn btn-lg btn-primary items-center">
                        Exporter en PDF
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
