<?php

use Illuminate\Support\Facades\Route;

// 1. Home Route
Route::get('/', function () {
    return view('home');
})->name('home');

// 2. About Route
Route::get('/about-us', function () {
    return view('about');
})->name('about');

// 3. Post Route
Route::get('/my-post', function () {
    return view('post');
})->name('mypost');

// 4. Redirect Route
Route::redirect('/old-about', '/about-us');

// 5. Route Group
Route::prefix('page')->group(function () {

    Route::get('/about', function () {
        return "Page About";
    });

    Route::get('/gallery', function () {
        return "Page Gallery";
    });

    Route::get('/post/first-post', function () {
        return "First Post";
    });

});

// 6. Fallback Route
Route::fallback(function () {
    return "<h1>Page Not Found</h1>";
});
