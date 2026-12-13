<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home', ['user' => 'manthan']);
});

Route::get('/home', function () {
    return view('home')->with('user', 'manthan');
});

Route::get('/home', function () {
    return view('home')->withUser('manthan');
});
