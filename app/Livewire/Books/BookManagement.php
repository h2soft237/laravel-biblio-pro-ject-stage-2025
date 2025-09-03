<?php

namespace App\Livewire\Books;

use App\Models\Book;
use App\Models\Author;
use App\Models\Setting;
use Livewire\Component;
use App\Models\Category;
use App\Models\Borrowing;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Devrabiul\ToastMagic\Facades\ToastMagic;


#[Layout('layouts.app')]
class BookManagement extends Component
{
    use WithFileUploads, WithPagination;

    public $books;
    public $categories;
    public $authors;
    public $editingBook = null;

    // Propriétés du formulaire
    public $title;
    public $isbn;
    public $published_year;
    public $description;
    public $coverImage;
    public $quantity = 1; // Default quantity to 1
    public $is_borrowed = false; // Par défaut, le livre n'est pas emprunté

    // Propriétés de sélection multiple
    public $selectedCategory = null; // Un seul id
    public $selectedAuthors = [];

    // Propriétés de recherche et de filtres
    public $search = '';
    public $selectedCategoryFilter = null;
    public $selectedAuthorFilter = null;

    public function mount()
    {
        Gate::authorize('manage books');
         // Seuls les utilisateurs avec la permission "manage settings" peuvent accéder
        /* if (Gate::denies('manage books')) {
            abort(403, 'Accès non autorisé.');
        } */
        $this->categories = Category::all();
        $this->authors = Author::all();
    }

    /**
     * Ouvre le formulaire d'édition pour un livre.
     */
    public function editBook($bookId)
    {
       // Gate::authorize('update books');

        $this->editingBook = Book::findOrFail($bookId);
        $this->title = $this->editingBook->title;
        $this->description = $this->editingBook->description;
        $this->isbn = $this->editingBook->isbn;
        $this->published_year = $this->editingBook->published_year;
        $this->quantity = $this->editingBook->quantity; // Load quantity for editing

        $this->selectedCategory = $this->editingBook->category_id;
        $this->selectedAuthors = $this->editingBook->authors->pluck('id')->toArray();

        $this->coverImage = null; // Réinitialiser l'image pour l'upload
    }

    /**
     * Ferme le formulaire d'édition.
     */
    public function cancelEdit()
    {
        $this->editingBook = null;
        $this->reset(['title', 'isbn', 'published_year', 'description', 'coverImage', 'selectedCategory', 'selectedAuthors', 'quantity']);
    }

    /**
     * Ajoute un nouveau livre.
     */
    public function addBook()
    {
        //Gate::authorize('create books');

        $validatedData = $this->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1800|max:2099',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0', // Validation for quantity
            'coverImage' => 'nullable|image|max:2048', // Validation de l'image (2 Mo max)
            'selectedCategory' => 'required|numeric',
            'selectedAuthors' => 'required|array',
        ]);

        if ($this->coverImage) {
            $validatedData['cover_image'] = $this->coverImage->store('covers', 'public');
        }

        $book = Book::create([
            'title' => $this->title,
            'isbn' => $this->isbn,
            'published_year' => $this->published_year,
            'quantity' => $this->quantity, // Save the quantity
            'description' => $this->description,
            'cover_image' => $validatedData['cover_image'] ?? null,
            'category_id' => $this->selectedCategory,
        ]);

        // Synchronisation des relations
        $book->authors()->sync($this->selectedAuthors);

        $this->reset(['title', 'isbn', 'published_year', 'description', 'coverImage', 'selectedCategory', 'selectedAuthors', 'quantity']);
        session()->flash('message', 'Livre ajouté avec succès.');
        ToastMagic::success("Success!", 'Livre ajouté avec succès.');
    }

    /**
     * Met à jour un livre existant.
     */
    public function updateBook()
    {
        //Gate::authorize('update books');

        $validatedData = $this->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string',
            'published_year' => 'nullable|integer|min:1800|max:2099',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'coverImage' => 'nullable|image|max:2048', // Validation de l'image (2 Mo max)
            'selectedCategory' => 'required|numeric',
            'selectedAuthors' => 'required|array',
        ]);

        if ($this->coverImage) {
            // Suppression de l'ancienne image si elle existe
            if ($this->editingBook->cover_image) {
                Storage::disk('public')->delete($this->editingBook->cover_image);
            }
            $validatedData['cover_image'] = $this->coverImage->store('covers', 'public');
        }

        $this->editingBook->update([
            'title' => $this->title,
            'isbn' => $this->isbn,
            'published_year' => $this->published_year,
            'quantity' => $this->quantity, // Update the quantity
            'description' => $this->description,
            'cover_image' => $validatedData['cover_image'] ?? $this->editingBook->cover_image,
            'category_id' => $this->selectedCategory,
        ]);
        $this->editingBook->authors()->sync($this->selectedAuthors);

        $this->cancelEdit();
        session()->flash('message', 'Livre mis à jour avec succès.');
        ToastMagic::success("Success!", 'Livre mis à jour avec succès.');
    }

    /**
     * Supprime un livre.
     */
    public function deleteBook($bookId)
    {
        //Gate::authorize('delete books');

        $book = Book::findOrFail($bookId);
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        $book->delete();

        session()->flash('message', 'Livre supprimé avec succès.');
        ToastMagic::success("Success!", 'Livre supprimé avec succès.');

    }

    /**
     * Emprunte un livre pour l'utilisateur connecté.
     */
    public function borrowBook($bookId)
    {
        //Gate::authorize('borrow books');

        if (Auth::guest()) {
            session()->flash('error', 'Vous devez être connecté pour emprunter un livre.');
            ToastMagic::add('error', 'Vous devez être connecté pour emprunter un livre.');
            return;
        }

        $book = Book::findOrFail($bookId);

         // Check if there is a book available
        if ($book->quantity <= 0) {
            session()->flash('error', 'Ce livre est déjà emprunté.');
            return;
        }

        // Vérifier si le livre est déjà emprunté
        if ($book->is_borrowed) {
            session()->flash('error', 'Ce livre est déjà emprunté.');
            ToastMagic::add('error', 'Ce livre est déjà emprunté.');
            return;
        }

        // Vérifier si l'utilisateur a des livres en retard (pénalités)
        $hasLateBooks = Borrowing::where('member_id', Auth::id())
                                 ->where('due_date', '<', now())
                                 ->exists();
        if ($hasLateBooks) {
            session()->flash('error', 'Vous avez des emprunts en retard. Veuillez les retourner avant d\'emprunter un nouveau livre.');
            return;
        }

        // Création de l'emprunt
        Borrowing::create([
            'book_id' => $book->id,
            'member_id' => Auth::id(),
            'borrowed_at' => now(),
            'due_date' => now()->addDays(Setting::where('key', 'loan_duration')->value('value')), // Date de retour dans 14 jours par defaut
        ]);

        // Mise à jour du statut du livre
        // Mise à jour de la quantité du livre
        $book->decrement('quantity');
        $book->is_borrowed = true;
        $book->save();

        session()->flash('message', 'Livre emprunté avec succès.');
        ToastMagic::success("Success!", 'Livre emprunté avec succès.');

    }

    /**
     * Gère le retour d'un livre.
     */
    public function returnBook($bookId)
    {
        //Gate::authorize('borrow books'); // Assuming the same permission for return

        if (Auth::guest()) {
            session()->flash('error', 'Vous devez être connecté pour retourner un livre.');
            ToastMagic::add('error', 'Vous devez être connecté pour retourner un livre.');
            return;
        }

        $borrowing = Borrowing::where('member_id', Auth::id())
                              ->where('book_id', $bookId)
                              ->first();

        if (!$borrowing) {
            session()->flash('error', 'Ce livre n\'a pas été emprunté par vous.');
            ToastMagic::add('error', 'Ce livre n\'a pas été emprunté par vous.');
            return;
        }

        $book = Book::findOrFail($bookId);

        // Supprimer l'enregistrement de l'emprunt
        //$borrowing->delete();

        // Incrémenter la quantité de livres disponibles
        $book->increment('quantity');

        session()->flash('message', 'Livre retourné avec succès.');
        ToastMagic::success("Success!", 'Livre retourné avec succès.');

    }

    /**
     * Sélectionne/désélectionne tous les auteurs
     */
    public function toggleAllAuthors($action)
    {
        if ($action === 'select') {
            $this->selectedAuthors = $this->authors->pluck('id')->toArray();
        } else {
            $this->selectedAuthors = [];
        }
    }

    /**
     * Réinitialise les filtres.
     */
    public function resetFilters()
    {
        $this->reset(['search', 'selectedCategoryFilter', 'selectedAuthorFilter']);
    }

    public function render()
    {
        $query = Book::query()
            ->with(['category', 'authors'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->selectedCategoryFilter, function ($query) {
                $query->where('category_id', $this->selectedCategoryFilter);
            })
            ->when($this->selectedAuthorFilter, function ($query) {
                $query->whereHas('authors', function ($subQuery) {
                    $subQuery->where('authors.id', $this->selectedAuthorFilter);
                });
            });

        return view('livewire.books.book-management', [
            'books' => $query->paginate(10),
        ]);

    }

}
