<div>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Mes Emprunts</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 alert-message" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 alert-message" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">{{ __('Search') }}</h5>
            <div class="row g-3">
                <div class="col-md-12">
                    <input type="text" class="form-control" placeholder="{{ __('Search for a book...') }}" wire:model.live.debounce.300ms="search">
                </div>
            </div>
        </div>
    </div>
    <!-- Liste des emprunts en cours -->
    <div class="card card-dark">
        <div class="card-header">
            <h3 class="text-2xl font-bold">{{ __('Emprunts en cours') }}</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table-auto table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Titre du livre</th>
                            <th>Date d'emprunt</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($borrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->borrowed_at->format('d/m/Y') }}</td>
                                <td>
                                    <button wire:click="showReturnConfirmation({{ $borrowing->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full transition duration-300 ease-in-out transform hover:-translate-y-1">
                                        Rendre
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-gray-500">
                                    Aucun emprunt en cours.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $borrowings->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des emprunts -->
    <div class="card card-dark">
        <div class="card-header">
            <h3 class="text-2xl font-bold">{{ __('Historique des emprunts') }}</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table-auto table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Titre du livre</th>
                            <th>Date d'emprunt</th>
                            <th>Date de retour</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $item)
                            <tr>
                                <td>{{ $item->book->title }}</td>
                                <td>{{ $item->borrowed_at->format('d/m/Y') }}</td>
                                <td>{{ $item->returned_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-gray-500">
                                    Aucun livre n'a encore été rendu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $history->links('livewire::bootstrap') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de retour -->
    @if ($showReturnModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4.125a1.5 1.5 0 01-2.125-2.125L8.75 12 5.062 8.312a1.5 1.5 0 012.125-2.125L12 9.25l3.688-3.687a1.5 1.5 0 012.125 2.125L15.25 12l3.688 3.688a1.5 1.5 0 01-2.125 2.125L12 14.75l-3.688 3.687a1.5 1.5 0 01-2.125-2.125z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    Confirmer le retour
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Êtes-vous sûr de vouloir marquer ce livre comme rendu ?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" wire:click="returnBook" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Rendre
                        </button>
                        <button type="button" wire:click="$set('showReturnModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Annuler
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

