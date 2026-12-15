<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        // El rol ya lo ha comprobado el middleware 'rol:admin'.
        return view('admin.index');
    }
}