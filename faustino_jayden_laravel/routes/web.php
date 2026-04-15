<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');

Route::get('/blog', function () {
    $posts = [
        [
            'id' => 1,
            'title' => 'My First Blog Post',
            'excerpt' => 'This is a short summary of my first post.',
            'author' => 'Jayden',
            'created_at' => now(),
        ],
        [
            'id' => 2,
            'title' => 'Learning Laravel Basics',
            'excerpt' => 'Some tips and tricks I learned while starting Laravel.',
            'author' => 'Jayden',
            'created_at' => now(),
        ],
    ];
    return view('blog', compact('posts'));
})->name('blog');

Route::get('/blog/{id}', function ($id) {
    $post = [
        'title' => "Blog Post #$id",
        'content' => "This is the full content of post #$id.",
        'author' => 'Jayden',
        'created_at' => now(),
    ];
    return view('post', compact('post'));
})->name('posts.show');

Route::view('/contact', 'contact')->name('contact');



Route::get('/projects', function () {
    $projects = [
        [
            'id' => 1,
            'title' => 'E-Commerce Website',
            'description' => 'Built with Laravel and Vue.js',
            'details' => 'A full-featured e-commerce platform with shopping cart, payment integration, and admin dashboard.',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
            'year' => 2024
        ],
        [
            'id' => 2,
            'title' => 'Blog Platform',
            'description' => 'Content management system',
            'details' => 'A modern blogging platform with markdown support, categories, tags, and user comments.',
            'technologies' => ['Laravel', 'Blade', 'TailwindCSS'],
            'year' => 2023
        ],
        [
            'id' => 3,
            'title' => 'Task Manager',
            'description' => 'Project management tool',
            'details' => 'Collaborative task management with team assignments, deadlines, and progress tracking.',
            'technologies' => ['Laravel', 'Livewire', 'Alpine.js'],
            'year' => 2024
        ]
    ];

    return view('project', ['projects' => $projects]);
})->name('projects');



Route::get('/projects/{id}', function ($id) {
    $projects = [
        [
            'id' => 1,
            'title' => 'E-Commerce Website',
            'description' => 'Built with Laravel and Vue.js',
            'details' => 'A full-featured e-commerce platform with shopping cart, payment integration, and admin dashboard.',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
            'year' => 2024
        ],
        [
            'id' => 2,
            'title' => 'Blog Platform',
            'description' => 'Content management system',
            'details' => 'A modern blogging platform with markdown support, categories, tags, and user comments.',
            'technologies' => ['Laravel', 'Blade', 'TailwindCSS'],
            'year' => 2023
        ],
        [
            'id' => 3,
            'title' => 'Task Manager',
            'description' => 'Project management tool',
            'details' => 'Collaborative task management with team assignments, deadlines, and progress tracking.',
            'technologies' => ['Laravel', 'Livewire', 'Alpine.js'],
            'year' => 2024
        ]
    ];

    $project = null;
    foreach ($projects as $p) {
        if ($p['id'] == $id) {
            $project = $p;
            break;
        }
    }

    if (!$project) {
        abort(404, 'Project not found');
    }

    return view('layouts.project-detail', ['project' => $project]);
})->name('project.show');