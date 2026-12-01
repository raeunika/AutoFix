<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produks = Produk::where('stok', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('produks'));
    }
}