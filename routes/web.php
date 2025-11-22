<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Redirect guests to login; logged-in users see landing
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect('/login');
    }
    return view('landing');
});

// Optional public landing preview (if you want)
Route::get('/landing', function () {
    return view('landing');
});

// Public pages
Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

// Work page
Route::get('/work', function () {
    $projects = [
        [
            'title' => 'Project 1',
            'description' => 'Description here',
            'image' => '/images/sample1.png'
        ],
        [
            'title' => 'Project 2',
            'description' => 'Description here',
            'image' => '/images/sample2.png'
        ]
    ];
    return view('work', compact('projects'));
});

// Signout confirmation page
Route::get('/signout', function () {
    return view('signout');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);
