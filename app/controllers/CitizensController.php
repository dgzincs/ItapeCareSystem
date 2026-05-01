<?php

namespace App\Controllers;

class CitizensController extends Controller
{
    public function index()
    {
        response()->render('citizen');
    }
}
