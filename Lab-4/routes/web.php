<?php

use Illuminate\Support\Facades\Route;

// 1. Required Parameter
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

// 2. Optional Parameter
Route::get('/user-name/{name?}', function ($name = 'Guest') {
    return "Hello " . $name;
});

// 3. Multiple Parameters
Route::get('/post/{id}/comment/{commentId}', function ($id, $commentId) {
    return "Post ID: " . $id . "<br>Comment ID: " . $commentId;
});

// 4. Number Constraint
Route::get('/number/{id}', function ($id) {
    return "Number ID: " . $id;
})->whereNumber('id');

// 5. Alphabet Constraint
Route::get('/name/{name}', function ($name) {
    return "Name: " . $name;
})->whereAlpha('name');

// 6. Alphanumeric Constraint
Route::get('/value/{id}', function ($id) {
    return "Value: " . $id;
})->whereAlphaNumeric('id');

// 7. Custom Constraint
Route::get('/custom/{id}', function ($id) {
    return "Custom ID: " . $id;
})->where('id', '[0-9]+');
