<div>
    <h2 class="h3 fw-bold mb-4">{{ __('Book Management') }}</h2>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 alert-message" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 alert-message" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif --}}
    {{-- <div class="card card-info">
        <div class="card-header">
        <h3 class="card-title">Add Book</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form wire:submit="save">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="title" class="form-label">Titre</label>
                            <input wire:model="title" type="text" class="form-control @error('title') is-invalid @enderror" id="title" placeholder="Enter Title">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input wire:model="isbn" type="text" class="form-control @error('isbn') is-invalid @enderror" id="isbn" placeholder="Enter ISBN">
                            @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="published_year" class="form-label">Année de Publication</label>
                            <input wire:model="published_year" type="number" class="form-control @error('published_year') is-invalid @enderror" id="published_year">
                            @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="cover_image_file" class="form-label">Image de Couverture</label>
                            <input wire:model="cover_image_file" type="file" class="form-control @error('cover_image_file') is-invalid @enderror" id="cover_image_file">
                            @error('cover_image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror

                            @if ($cover_image_file)
                                <img src="{{ $cover_image_file->temporaryUrl() }}" class="mt-2" style="max-width: 150px;">
                            @elseif ($cover_image_path)
                                <img src="{{ asset('storage/' . $cover_image_path) }}" class="mt-2" style="max-width: 150px;">
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label">Catégorie</label>
                            <select wire:model="category_id" class="form-control select2 @error('category_id') is-invalid @enderror" id="category_id">
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="author_ids" class="form-label">Auteurs</label>
                            <select wire:model="author_ids" class="select2 @error('author_ids') is-invalid @enderror" multiple="multiple" data-placeholder="Select Authors" style="width: 100%;" id="author_ids">
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                            @error('author_ids') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
                <button type="submit" class="btn btn-success">
                    {{ $isEditing ? 'Mettre à jour' : 'Ajouter' }}
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div> --}}
    <!-- Formulaire d'ajout/modification de livre -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h2 class="text-2xl font-bold">
                @if ($editingBook)
                    {{ __('Edit Book') }}
                @else
                    {{ __('Add Book') }}
                @endif
            </h2>
        </div>
        <div class="card-body">
            <form wire:submit.prevent="{{ $editingBook ? 'updateBook' : 'addBook' }}">
                <div class="mb-3">
                    <label for="title" class="form-label">{{ __('Title') }}</label>
                    <input type="text" class="form-control" id="title" wire:model.defer="title">
                    @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" wire:model.defer="isbn" id="isbn" class="form-control">
                    @error('isbn') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="published_year" class="form-label">Année de publication</label>
                    <input type="number" wire:model.defer="published_year" id="published_year" class="form-control">
                    @error('published_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">{{ __('Description') }}</label>
                    <textarea class="form-control" id="description" wire:model.defer="description" rows="3"></textarea>
                    @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                 <div class="mb-3">
                    <label for="quantity" class="form-label">{{ __('Quantity') }}</label>
                    <input type="number" class="form-control" id="quantity" wire:model.defer="quantity" min="0">
                    @error('quantity') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="mb-3">
                    <label for="coverImage" class="form-label">{{ __('Cover Image') }}</label>
                    <input type="file" class="form-control" id="coverImage" wire:model.live="coverImage">
                    @error('coverImage') <span class="text-danger">{{ $message }}</span> @enderror

                    <!-- Aperçu de l'image -->
                    @if ($coverImage)
                        <img src="{{ $coverImage->temporaryUrl() }}" class="mt-2 rounded" style="max-width: 150px; height: auto;">
                    @elseif ($editingBook && $editingBook->cover_image)
                        <img src="{{ asset('storage/' . $editingBook->cover_image) }}" alt="{{ $editingBook->title }}" class="mt-2 rounded" style="max-width: 150px; height: auto;">
                    @endif
                </div>

                <!-- Gestion des catégories -->
                <div class="mb-3">
                    <label for="category" class="form-label">{{ __('Category') }}</label>
                    <select class="form-control select2" id="category" wire:model.defer="selectedCategory">
                        <option value="">{{ __('Select a category') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('selectedCategory') <span class="text-danger d-block mt-2">{{ $message }}</span> @enderror
                </div>

                <!-- Gestion des auteurs -->
                <div class="mb-3">
                    <label class="form-label">{{ __('Authors') }}</label>
                    <div class="mb-2">
                        <button type="button" class="btn btn-sm btn-outline-primary mr-2" wire:click="toggleAllAuthors('select')">{{ __('Select All') }}</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="toggleAllAuthors('deselect')">{{ __('Deselect All') }}</button>
                    </div>
                    @foreach ($authors as $author)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="author-{{ $author->id }}" value="{{ $author->id }}" wire:model.defer="selectedAuthors">
                            <label class="form-check-label" for="author-{{ $author->id }}">{{ $author->name }}</label>
                        </div>
                    @endforeach
                    @error('selectedAuthors') <span class="text-danger d-block mt-2">{{ $message }}</span> @enderror
                </div>

                <div class="d-flex justify-content-end">
                    @if ($editingBook)
                        <button type="button" class="btn btn-secondary me-2" wire:click="cancelEdit">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Update Book') }}</button>
                    @else
                        <button type="submit" class="btn btn-primary">{{ __('Add Book') }}</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
    <!-- Recherche et filtres -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h2 class="text-2xl font-bold">{{ __('Search and Filter') }}</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="{{ __('Search by title or description...') }}" wire:model.live.debounce.300ms="search">
                </div>
                <div class="col-md-4">
                    <select class="form-control select2" wire:model.live="selectedCategoryFilter">
                        <option value="">{{ __('Filter by Category') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-control select2" wire:model.live="selectedAuthorFilter">
                        <option value="">{{ __('Filter by Author') }}</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 text-end mt-2">
                    <button class="btn btn-outline-secondary" wire:click="resetFilters">{{ __('Reset Filters') }}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="text-2xl font-bold">{{ __('Book List') }}</h2>
            {{-- <h1 class="text-2xl font-bold mb-4">Liste des livres</h1> --}}
        </div>
        <div class="card-body">
            @if($books)
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Cover') }}</th>
                                <th scope="col">{{ __('Title') }}</th>
                                <th scope="col">{{ __('Authors') }}</th>
                                <th scope="col">{{ __('Category') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Quantity') }}</th>
                                <th scope="col">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr>
                                    <th scope="row">{{ $book->id }}</th>
                                    <td>
                                        @if ($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Book cover" class="img-thumbnail" style="width: 80px; height: auto;">
                                        @else
                                            <img src="https://placehold.co/80x120/E8E8E8/000000?text=No+Cover" alt="No cover" class="img-thumbnail">
                                        @endif
                                    </td>
                                    <td>{{ $book->title }}</td>
                                    <td>
                                        @foreach ($book->authors as $author)
                                            <span class="badge bg-primary me-1">{{ $author->name }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if ($book->category)
                                            <span class="badge bg-info me-1">{{ $book->category->name }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($book->is_borrowed)
                                            <span class="badge bg-warning text-dark">{{ __('Borrowed') }}</span>
                                        @else
                                            <span class="badge bg-success">{{ __('Available') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $book->quantity }}</td>
                                    <td>
                                        <button wire:click="editBook({{ $book->id }})" class="btn btn-sm btn-outline-primary mb-1">{{ __('Edit') }}</button>
                                        <button wire:click="deleteBook({{ $book->id }})" class="btn btn-sm btn-outline-danger mb-1">{{ __('Delete') }}</button>

                                        @if (!$book->is_borrowed)
                                            <button wire:click="borrowBook({{ $book->id }})" class="btn btn-sm btn-success mb-1">{{ __('Borrow') }}</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $books->links() }}
                </div>
            @else
                <div class="alert alert-info">Aucun livre trouvé.</div>
            @endif
        </div>
    </div>
</div>
{{-- <div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
        </div>
    </div>
</div> --}}
