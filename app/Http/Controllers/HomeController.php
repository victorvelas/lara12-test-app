<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Laravel\Fortify\Features;

class HomeController extends Controller
{
    
    
    public function index()
    {
        return view('standar-blog.Home');
        /* return Inertia::render('Welcome', [
            'canRegister' => Features::enabled(Features::registration()),
        ]); */
    }
}
