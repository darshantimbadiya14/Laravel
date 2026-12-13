<?php

use Illuminate\Support\Facades\Route;

Route::get('/blog-page', function () {
    return view('blog');
})->name('MY BLOG');
