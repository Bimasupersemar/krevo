<?php

namespace App\Http\Controllers;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('index', compact('produk'));
    }
}
    
