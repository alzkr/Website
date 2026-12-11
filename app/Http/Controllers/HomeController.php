<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Station; // Panggil model Station

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data artikel
        $articles = Article::latest()->get();
        
        // Ambil semua data stasiun pengamatan
        $stations = Station::all(); 

        // Kirim kedua data tersebut ke halaman depan
        return view('welcome', compact('articles', 'stations'));
    }
}