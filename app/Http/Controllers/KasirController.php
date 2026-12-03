<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class KasirController extends Controller
{
    public function index()
    {
        $menu = Menu::latest()->get();

        return view('kasir.index', compact('menu'));
    }
}