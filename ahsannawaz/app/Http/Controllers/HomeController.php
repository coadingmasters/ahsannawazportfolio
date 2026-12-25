<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /** The home page is a fixed design, so it needs nothing from the database. */
    public function index()
    {
        return view('welcome');
    }
}
