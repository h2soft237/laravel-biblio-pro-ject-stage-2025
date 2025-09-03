<div>
    <h2 class="h3 fw-bold mb-4">Gestion du profil</h2>

    <!-- Messages Flash -->
    @if (session()->has('flashMessage'))
        <div class="alert-message alert alert-{{ session('flashMessageType') === 'success' ? 'success' : 'danger' }} alert-dismissible fade show" role="alert">
            {{ session('flashMessage') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Section Mise à jour des informations du profil -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 card-secondary">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-3">Informations du profil</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="updateProfile">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="name" wire:model.defer="name">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" wire:model.defer="email">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer les informations</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section Mise à jour de la photo de profil -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 card-secondary">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-3">Photo de profil</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column align-items-center mb-3">
                        @if ($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        @elseif (Auth::user()->profile_image)
                            <img src="{{ Storage::url(Auth::user()->profile_image) }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            {{-- <div class="bg-light d-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 150px; height: 150px;">
                                <i class="bi bi-person-fill" style="font-size: 4rem;"></i>
                            </div> --}}
                            <img src="{{ asset('profile_images/profile.png') }}" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        @endif
                        <p class="text-muted text-center"><small>Formats supportés : JPG, PNG. Max : 1 Mo.</small></p>
                    </div>

                    <form wire:submit.prevent="savePhoto">
                        <div class="mb-3">
                            <label for="profilePhoto" class="form-label">Sélectionner une photo</label>
                            <input type="file" class="form-control" id="profilePhoto" wire:model="photo">
                            @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                             <button type="submit" class="btn btn-primary">Télécharger la photo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section Mise à jour du mot de passe -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 card-secondary">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-3">Mettre à jour le mot de passe</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="updatePassword">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input type="password" class="form-control" id="current_password" wire:model.defer="current_password">
                            @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control" id="new_password" wire:model.defer="new_password">
                            @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input type="password" class="form-control" id="new_password_confirmation" wire:model.defer="new_password_confirmation">
                            @error('new_password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
