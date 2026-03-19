<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/jobs', function () {
    $jobs = [
        ['id' => 1, 'title' => 'Frontend Developer', 'salary' => '$2000'],
        ['id' => 2, 'title' => 'Backend Developer', 'salary' => '$2500'],
        ['id' => 3, 'title' => 'Full Stack Developer', 'salary' => '$3000'],
    ];

    return view('jobs', ['jobs' => $jobs]);
});


Route::get('/jobs/{id}', function ($id) {
    $jobs = [
        1 => ['id' => 1, 'title' => 'Frontend Developer', 'salary' => '$2000', 'description' => 'Works with React'],
        2 => ['id' => 2, 'title' => 'Backend Developer', 'salary' => '$2500', 'description' => 'Works with Node.js'],
        3 => ['id' => 3, 'title' => 'Full Stack Developer', 'salary' => '$3000', 'description' => 'Works with MERN'],
    ];

    if (!isset($jobs[$id])) {
        abort(404);
    }

    return view('job', ['job' => $jobs[$id]]);
});