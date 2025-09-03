<div>
    <h1 class="text-3xl font-bold mb-6">
        {{ $isEditing ? 'Éditer un Auteur' : 'Ajouter un Auteur' }}
    </h1>

    <form wire:submit="save">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input wire:model="name" type="text" class="form-control" id="name">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="biography" class="form-label">Biographie</label>
            <textarea wire:model="biography" class="form-control" id="biography" rows="5"></textarea>
            @error('biography') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">
            {{ $isEditing ? 'Mettre à jour' : 'Ajouter' }}
        </button>
        <a href="{{ route('authors.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
