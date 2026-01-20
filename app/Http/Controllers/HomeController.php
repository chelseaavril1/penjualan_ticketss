<?php

namespace App\Http\Controllers;

use App\Models\Jalur;

class HomeController extends Controller
{
    public function index()
    {
        $jalurOpen = Jalur::where('status','open')->count();
        return view('welcome', compact('jalurOpen'));
    }
}