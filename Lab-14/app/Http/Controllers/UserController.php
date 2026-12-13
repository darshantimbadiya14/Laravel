<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function display()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }
}
