<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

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
