<div>
    <h1 class="text-3xl font-bold mb-6">Liste des Catégories</h1>

    @if (session()->has('message'))
        <div class="alert alert-success alert-message">{{ session('message') }}</div>
    @endif

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="input-group" style="width: 50%;">
            <input wire:model.live.debounce.300ms="search" type="text" class="form-control" placeholder="Rechercher une catégorie...">
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Ajouter une catégorie</a>
    </div>

    @if($categories->count())
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Éditer</a>
                        <button wire:click="confirmDelete({{ $category->id }})" class="btn btn-sm btn-danger">Supprimer</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $categories->links() }}
    @else
        <div class="alert alert-info">Aucune catégorie trouvée.</div>
    @endif

    @if($showDeleteModal)
        <div class="modal d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" wire:click="cancelDelete"></button>
                    </div>
                    <div class="modal-body">
                        Êtes-vous sûr de vouloir supprimer cette catégorie ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="cancelDelete">Annuler</button>
                        <button type="button" class="btn btn-danger" wire:click="delete">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
