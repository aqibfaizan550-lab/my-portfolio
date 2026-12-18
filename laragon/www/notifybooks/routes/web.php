<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\HomeController;

use App\Http\Controllers\MainController;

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

Route::middleware(['auth'])->prefix('admin')->group(function () {
    // AUTHOR'S ROUTE
    Route::controller(Authorcontroller::class)->group(function() {
        Route::get('author', 'index')->name("author.all");
        Route::get('author/create', 'create')->name('author.create');
        Route::post('author/store', 'store')->name('author.store');
        Route::get('author/{id}/edit', 'edit')->name('author.edit');
        Route::put('author/update/{id}', 'update')->name('author.update');
        Route::get('author/delete/{id}', 'delete')->name('author.delete');
        Route::get('author/{id}/status', 'status')->name('author.status');

        Route::get('author/active_all_status', 'active_all_status')->name('author.active.all.status');
        Route::get('author/deactive_all_status', 'deactive_all_status')->name('author.deactive.all.status');
        Route::get('author/delete_all', 'delete_all')->name('author.delete.all');
    });

    // CATEGORIES ROUTE
    Route::controller(Categorycontroller::class)->group(function() {
        Route::get('category', 'index')->name('category.all');
        Route::get('category/create', 'create')->name('category.create');
        Route::post('category/store', 'store')->name('category.store');
        Route::get('category/{id}/edit', 'edit')->name('category.edit');
        Route::put('category/update/{id}', 'update')->name('category.update');
        Route::get('category/delete/{id}', 'delete')->name('category.delete');
        Route::get('category/{id}/status', 'status')->name('category.status');
    });

        // BOOK ROUTE
    Route::controller(Bookcontroller::class)->group(function() {
        Route::get('book', 'index')->name('book.all');
        Route::get('book/create', 'create')->name('book.create');
        Route::post('book/store', 'store')->name('book.store');
        Route::get('book/{id}/edit', 'edit')->name('book.edit');
        Route::put('book/update/{id}', 'update')->name('book.update');
        Route::get('book/delete/{id}', 'delete')->name('book.delete');
        Route::get('book/{id}/status', 'status')->name('book.status');
    });


    // MEDIA ROUTE
    Route::controller(Mediacontroller::class)->group(function() {
        Route::get('media', 'index')->name('media.all');
        Route::get('media/create', 'create')->name('media.create');
        Route::post('media/store', 'store')->name('media.store');
        Route::get('media/{id}/edit', 'edit')->name('media.edit');
        Route::put('media/update/{id}', 'update')->name('media.update');
        Route::get('media/delete/{id}', 'delete')->name('media.delete');
        Route::get('media/{id}/status', 'status')->name('media.status');
    });

    // TEAM ROUTE
    Route::controller(Teamcontroller::class)->group(function() {
        Route::get('team', 'index')->name('team.all');
        Route::get('team/create', 'create')->name('team.create');
        Route::post('team/store', 'store')->name('team.store');
        Route::get('team/{id}/edit', 'edit')->name('team.edit');
        Route::put('team/update/{id}', 'update')->name('team.update');
        Route::get('team/delete/{id}', 'delete')->name('team.delete');
        Route::get('team/{id}/status', 'status')->name('team.status');

    });

    // ADMIN PROFILE ROUTES
    Route::controller(HomeController::class)->group(function() {
        Route::get('profile', 'profile')->name('profile');
        Route::post('profile_update', 'profile_update')->name('profile_update');
        Route::post('update_password', 'update_password')->name('update.password');
    });
       
}); // ADMIN ROUTE END

Route::prefix('admin')->group(function () {
    require __DIR__.'/auth.php';
});


// FRONTEND ROUTES 
Route::get('/about', [MainController::class, 'about'])->name('about');
Route::get('/gallery', [MainController::class, 'gallery'])->name('gallery');
Route::get('/author', [MainController::class, 'author'])->name('author');
Route::get('/author_detail/{slug}', [MainController::class, 'author_detail'])->name('author.detail');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');

Route::get('/category/{slug}', [MainController::class, 'category'])->name('category.page');
Route::get('/book/{slug}', [MainController::class, 'book'])->name('book.page');

Route::get('/', [MainController::class, 'index'])->name('home.page');