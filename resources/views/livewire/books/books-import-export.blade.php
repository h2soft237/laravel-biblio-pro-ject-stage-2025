<div>
    <h2 class="text-2xl font-bold mb-4">Importation & Exportation de Livres</h2>

    @if ($message)
        <div class="alert {{ $isSuccess ? 'alert-success' : 'alert-danger' }} alert-message">
            {{ $message }}
        </div>
    @endif

    <div class="card p-4 mb-4">
        <h5 class="card-title">Importer des Livres</h5>
        <form wire:submit="importBooks">
            <div class="mb-3">
                <label for="file" class="form-label">Sélectionner un fichier (.xlsx, .csv)</label>
                <input wire:model="file" type="file" class="form-control" id="file">
                @error('file') <div class="text-danger mt-2">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">
                <span wire:loading wire:target="file" class="spinner-border spinner-border-sm" role="status"></span>
                Importer
            </button>
        </form>
    </div>

    <div class="card p-4">
        <h5 class="card-title">Exporter les Livres</h5>
        <p>Cliquez sur le bouton ci-dessous pour télécharger un fichier Excel de tous les livres.</p>
        <button wire:click="exportBooks" class="btn btn-success">
            <span wire:loading wire:target="exportBooks" class="spinner-border spinner-border-sm" role="status"></span>
            Exporter
        </button>
    </div>
</div>
