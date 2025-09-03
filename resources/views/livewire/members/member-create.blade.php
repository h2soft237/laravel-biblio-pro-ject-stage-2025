<div>
    <h1 class="text-3xl font-bold mb-6">
        {{ $isEditing ? 'Éditer un Membre' : 'Ajouter un Membre' }}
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
            <label for="email" class="form-label">Email</label>
            <input wire:model="email" type="email" class="form-control" id="email">
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone_number" class="form-label">Numéro de Téléphone</label>
            <input wire:model="phone_number" type="text" class="form-control" id="phone_number">
            @error('phone_number') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Adresse</label>
            <textarea wire:model="address" class="form-control" id="address" rows="3"></textarea>
            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">
            {{ $isEditing ? 'Mettre à jour' : 'Ajouter' }}
        </button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
