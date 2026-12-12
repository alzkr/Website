<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $articles = Article::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$cari}%")
                ->orWhere('content', 'like', "%{$cari}%")))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('berita.index', compact('articles', 'cari'));
    }

    public function show(Article $article)
    {
        $lainnya = Article::whereKeyNot($article->getKey())->latest()->take(3)->get();

        return view('berita.show', compact('article', 'lainnya'));
    }
}
