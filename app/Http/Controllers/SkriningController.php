<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SkriningController extends Controller
{
    public function index()
    {
        return view('skrining.index');
    }
}
