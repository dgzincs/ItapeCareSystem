<?php

namespace App\Controllers;

class ManagersController extends Controller
{
    public function index()
    {
        response()->render('manager');
    }
}
