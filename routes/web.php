<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibrarianController;
use App\Http\Controllers\PayWayController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

// Redirect home to login or dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Route (Role-based view in controller)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Public / Student Catalog
Route::get('/catalog', [BookController::class, 'index'])->name('catalog.index')->middleware('auth');

// Admin Routes (Role: admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('librarians', LibrarianController::class)->except(['show', 'destroy']);
    Route::patch('librarians/{librarian}/toggle-status', [LibrarianController::class, 'toggleStatus'])
        ->name('librarians.toggle-status');
});

// Librarian & Admin Shared Management Routes (Role: admin, librarian)
Route::middleware(['auth', 'role:admin,librarian'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // Book Creation, Edit, Delete Management
    Route::get('books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('books', [BookController::class, 'store'])->name('books.store');
    Route::get('books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    
    // Borrowing approval & returns management
    Route::get('borrowings/manage', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::patch('borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::patch('borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    Route::patch('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
});

// Shared Book Viewing Routes (Accessible by All Logged-in Users: Student, Librarian, Admin)
Route::middleware('auth')->group(function () {
    Route::get('books', [BookController::class, 'index'])->name('books.index');
    Route::get('books/{book}', [BookController::class, 'show'])->name('books.show')->whereNumber('book');
});

// Student Borrowing & PayWay Routes (Role: student)
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('my-borrowings', [BorrowingController::class, 'history'])->name('borrowings.history');
    Route::post('borrowings/request', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('payway/checkout/{borrowing}', [PayWayController::class, 'checkout'])->name('payway.checkout');
    Route::get('payway/check/{borrowing}', [PayWayController::class, 'checkTransaction'])->name('payway.check');
    Route::post('payway/process/{borrowing}', [PayWayController::class, 'checkTransaction'])->name('payway.process');
});

// PayWay Pushback Webhook Route (Server-to-Server)
Route::post('payway/pushback', [PayWayController::class, 'pushback'])->name('payway.pushback');


// Shared Authenticated Routes (All Roles)
Route::middleware('auth')->group(function () {
    Route::get('receipts/{borrowing}', [ReceiptController::class, 'show'])->name('receipts.show');
});
