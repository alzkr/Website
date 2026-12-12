<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Bulletin;
use App\Services\BmkgService;

class HomeController extends Controller
{
    public function index(BmkgService $bmkg)
    {
        return view('welcome', [
            'presentWeather' => $bmkg->presentWeather(),
            'articles' => Article::latest()->take(3)->get(),
            'latestBulletin' => Bulletin::latest()->first(),
        ]);
    }
}
