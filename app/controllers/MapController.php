<?php

namespace App\Controllers;

class MapController extends Controller
{
    public function index()
    {
        response()->render('map');
    }
}
