<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\BookRequestController;



// Public Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/about_us', [PageController::class, 'aboutUs'])->name('aboutUs');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/signup', [PageController::class, 'signup'])->name('signup');
Route::get('/FAQ', [PageController::class, 'faq'])->name('faq');
Route::get('/request_book', [PageController::class, 'request_book'])->name('request_book');
Route::get('/popular_trending_books', [PageController::class, 'trending_books'])->name('trending_books');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Authentication Routes
Route::post('/login', [PageController::class, 'handleLogin'])->name('handleLogin'); //Handle login form submission
Route::post('/signup', [PageController::class, 'handleSignup'])->name('handleSignup'); //Handle signup form submission
Route::post('/logout', [PageController::class, 'logout'])->name('logout'); //Logout route

// Advanced Search
Route::get('/advancedSearch', [PageController::class, 'advancedSearch'])->name('advancedSearch');


//This is for passing book data to homepage for carousel - yet to be fully implemented w/database
// Route::get('/', [BookController::class, 'index'])->name('home'); - 5/10/2024 (not needed due to page controller function)

//Theme management route
Route::post('/theme', [ThemeController::class, 'change'])->name('theme.change');

//Book Request backend route
Route::post('/request', [BookRequestController::class, 'store'])->name('book.request');

// Collection Routes (Collection, Collection Results, Book Page)
Route::prefix('collection')->group(function () {
    Route::get('/', [PageController::class, 'collection'])->name('collection');
    Route::get('/{slug}', [PageController::class, 'showBooksBySubjectBySlug'])->name('collection.show');
});

// Book Routes (For Carousel, Borrowing, and Wishlist)
Route::prefix('book')->group(function () {
    // Wishlist and Borrowing (Requires Authentication)
    Route::middleware('auth')->group(function () {
        Route::post('{id}/add-to-wishlist', [BookController::class, 'addToWishlist'])->name('book.addToWishlist');
        Route::delete('{id}/remove-from-wishlist', [BookController::class, 'removeFromWishlist'])->name('book.removeFromWishlist');
        Route::post('{id}/borrow', [BookController::class, 'borrowBook'])->name('book.borrow');
    });

    // Individual Book Page
    Route::get('/{slug}', [PageController::class, 'bookPage'])->name('bookPage');
    Route::get('/{bookId}', [BookController::class, 'show'])->name('book.show');
});

// ACCOUNT
Route::get('/account_page', [PageController::class, 'accountPage'])->name('accountPage')->middleware('auth');
Route::post('/admin/{type}/{id}/toggle', [\App\Http\Controllers\AdminInboxController::class, 'toggle'])
    ->whereIn('type', ['messages', 'requests'])->whereNumber('id')
    ->name('admin.toggle')->middleware('auth');


Route::middleware('auth')->group(function () {
    // Update email
    Route::post('/account/update-email', [UserAccountController::class, 'updateEmail'])->name('account.updateEmail');

    // Update password
    Route::post('/account/update-password', [UserAccountController::class, 'updatePassword'])->name('account.updatePassword');

    // update username
    Route::post('/account/updateUsername', [UserAccountController::class, 'updateUsername'])->name('account.updateUsername');

    // update profile picture
    Route::post('/account/updateProfilePicture', [UserAccountController::class, 'updateProfilePicture'])->name('account.updateProfilePicture');

    // Delete account
    Route::delete('/account/delete', [UserAccountController::class, 'deleteAccount'])->name('account.delete');
});

Route::post('books/{book}/review', [BookController::class, 'submitReview'])->name('books.reviews.submit');

Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');


Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
