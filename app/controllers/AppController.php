<?php

namespace App\Controllers;

class AppController extends Controller
{
    public function index()
    {
        // Renderiza diretamente a view filha (dashboard) que estende o layout
        response()->render('components.dashboard');
    }

    public function reports(){
        response()->render('components.reports');
    }

    public function indicators(){
        response()->render('components.indicators');
    }

    public function establishments(){
        response()->render('components.establishments');
    }

    public function equipaments(){
        response()->render('components.equipaments');
    }
}
