<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h2 class="h3 fw-bold mb-4">{{ __('User Management') }}</h2>

            @if (session()->has('flashMessage'))
                <div class="alert alert-{{ session('flashMessageType') === 'success' ? 'success' : 'danger' }} alert-dismissible fade show" role="alert">
                    {{ session('flashMessage') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">{{ __('User List') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">{{ __('Name') }}</th>
                                    <th scope="col">{{ __('Email') }}</th>
                                    <th scope="col">{{ __('Roles') }}</th>
                                    <th scope="col">{{ __('Permissions') }}</th>
                                    <th scope="col">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <th scope="row">{{ $user->id }}</th>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @forelse ($user->roles as $role)
                                                <span class="badge bg-primary me-1">{{ $role->name }}</span>
                                            @empty
                                                <span class="badge bg-secondary">{{ __('None') }}</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            @forelse ($user->permissions as $permission)
                                                <span class="badge bg-info me-1">{{ $permission->name }}</span>
                                            @empty
                                                <span class="badge bg-secondary">{{ __('None') }}</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            <button wire:click="editUser({{ $user->id }})" class="btn btn-sm btn-outline-primary">{{ __('Edit') }}</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- Formulaire d'ajout d'utilisateur -->
            <div class="card shadow-sm mt-4 mb-4">
                <div class="card-header">
                    <h5 class="card-title fw-bold mb-3">{{ __('Add User') }}</h5>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="addUser">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newUserName" class="form-label">{{ __('Name') }}</label>
                                <input type="text" class="form-control" id="newUserName" wire:model.defer="newUserName">
                                @error('newUserName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="newUserEmail" class="form-label">{{ __('Email') }}</label>
                                <input type="email" class="form-control" id="newUserEmail" wire:model.defer="newUserEmail">
                                @error('newUserEmail') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newUserPassword" class="form-label">{{ __('Password') }}</label>
                                <input type="password" class="form-control" id="newUserPassword" wire:model.defer="newUserPassword">
                                @error('newUserPassword') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="newUserPasswordConfirmation" class="form-label">{{ __('Confirm Password') }}</label>
                                <input type="password" class="form-control" id="newUserPasswordConfirmation" wire:model.defer="newUserPasswordConfirmation">
                                @error('newUserPasswordConfirmation') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">{{ __('Add User') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Formulaire d'édition (visible si un utilisateur est sélectionné) -->
            @if ($editingUser)
                <div class="card shadow-sm mt-4">
                    <div class="card-header">
                        <h5 class="card-title fw-bold mb-3">{{ __('Edit User') }} : {{ $editingUser->name }}</h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="updateRolesAndPermissions">
                            <div class="mb-3">
                                <label class="form-label">{{ __('Roles') }}</label>
                                <div>
                                    @foreach ($roles as $role)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" wire:model.defer="selectedRoles" value="{{ $role->name }}" id="role-{{ $role->name }}">
                                            <label class="form-check-label" for="role-{{ $role->name }}">{{ $role->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Permissions') }}</label>
                                <div>
                                    @foreach ($permissions as $permission)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" wire:model.defer="selectedPermissions" value="{{ $permission->name }}" id="permission-{{ $permission->name }}">
                                            <label class="form-check-label" for="permission-{{ $permission->name }}">{{ $permission->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary mr-2" wire:click="cancelEdit">{{ __('Cancel') }}</button>
                                <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
