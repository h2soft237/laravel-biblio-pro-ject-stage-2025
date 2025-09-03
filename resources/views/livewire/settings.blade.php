<div>
    <h1 class="text-3xl font-bold mb-6">Paramètres de la Bibliothèque</h1>

    @if (session()->has('message'))
        <div class="alert alert-success alert-message">{{ session('message') }}</div>
    @endif

    <form wire:submit="save">
        <div class="mb-3">
            <label for="loan_duration" class="form-label">Durée d'emprunt (en jours)</label>
            <input wire:model="loan_duration" type="number" class="form-control" id="loan_duration">
            @error('loan_duration') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="max_books" class="form-label">Nombre maximum de livres par membre</label>
            <input wire:model="max_books" type="number" class="form-control" id="max_books">
            @error('max_books') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="penalty_duration" class="form-label">Durée de pénalité pour les retards (en jours)</label>
            <input wire:model="penalty_duration" type="number" class="form-control" id="penalty_duration">
            @error('penalty_duration') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
    </form>
</div>
