<?php

use App\Livewire\Reports;
use App\Livewire\Settings;
use App\Livewire\Dashboard;
use App\Livewire\UserManagement;
use App\Livewire\Books\BookIndex;
use App\Livewire\Books\BookCreate;
use App\Livewire\ProfileManagement;
use App\Livewire\Authors\AuthorIndex;
use App\Livewire\Members\MemberIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\Authors\AuthorCreate;
use App\Livewire\Members\MemberCreate;
use App\Http\Controllers\PdfController;
use App\Livewire\Books\BooksImportExport;
use App\Livewire\Borrowings\MyBorrowings;
use App\Livewire\Categories\CategoryIndex;
use App\Http\Controllers\ProfileController;
use App\Livewire\Borrowings\BorrowingIndex;
use App\Livewire\Categories\CategoryCreate;
use App\Http\Controllers\LanguageController;
use App\Livewire\Books\BookManagement;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

/* Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */

Route::middleware(['auth', 'verified'])->group(function () {
    // Route pour le tableau de bord
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
});

Route::middleware('auth')->group(function () {
/*     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 */
    // Route de gestion du profil utilisateur
    Route::get('/profile', ProfileManagement::class)->name('profile.edit');
    // Routes pour les livres
    Route::get('/books', BookManagement::class)->name('books.index');
    //Route::get('/books/create', BookCreate::class)->name('books.create');
    //Route::get('/books/{book}/edit', BookCreate::class)->name('books.edit');

    // Routes pour les auteurs
    Route::get('/authors', AuthorIndex::class)->name('authors.index');
    Route::get('/authors/create', AuthorCreate::class)->name('authors.create');
    Route::get('/authors/{author}/edit', AuthorCreate::class)->name('authors.edit');

    // Routes pour les catégories
    Route::get('/categories', CategoryIndex::class)->name('categories.index');
    Route::get('/categories/create', CategoryCreate::class)->name('categories.create');
    Route::get('/categories/{category}/edit', CategoryCreate::class)->name('categories.edit');

    // Routes pour les membres
    Route::get('/members', MemberIndex::class)->name('members.index');
    Route::get('/members/create', MemberCreate::class)->name('members.create');
    Route::get('/members/{member}/edit', MemberCreate::class)->name('members.edit');

    // Routes pour les emprunts
    Route::get('/borrowings', BorrowingIndex::class)->name('borrowings.index');

    // Routes pour mes emprunts
    Route::get('/my-borrowings', MyBorrowings::class)->name('borrowings.my');

    // Routes pour les paramètres
    Route::get('/settings', Settings::class)->name('settings');

    // Routes pour changer de langue
    Route::get('lang/{locale}',[LanguageController::class, 'changeLanguage'])->name('change.language');

    // Routes pour l'importation et l'exportation
    Route::get('/books/import-export', BooksImportExport::class)->name('books.import-export');

    // Routes pour les rapports
    Route::get('/reports', Reports::class)->name('reports');
    Route::get('/reports/pdf', [PdfController::class, 'generateReportPdf'])->name('reports.pdf');

    // Route de gestion des utilisateurs, accessible uniquement par l'administrateur
    Route::get('/users', UserManagement::class)->middleware('role:admin')->name('users');

    /* Route::get('/authors', Authors::class)->name('authors');
    Route::get('/categories', Categories::class)->name('categories');
    Route::get('/members', Members::class)->name('members'); */

});

require __DIR__.'/auth.php';
