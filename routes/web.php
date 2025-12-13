<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\PageController;

// PUBLIC ROUTES
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('landing');
});
Route::view('/landing', 'landing');
Route::get('/{pageName}', [PageController::class, 'show'])
    ->where('pageName', 'home|about|work|contact');

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::get('users/edit/{id}', [AdminController::class, 'editUser'])->name('users.edit');
    Route::post('users/update/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('users/delete/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('pages/{name}/edit', [AdminController::class, 'editPage'])->name('pages.edit');
    Route::post('pages/{name}/update', [AdminController::class, 'updatePage'])->name('pages.update');
    Route::post('pages/upload-image', [AdminController::class, 'uploadImage'])->name('pages.uploadImage');

    Route::resource('projects', AdminProjectController::class)->except(['show']);
});
