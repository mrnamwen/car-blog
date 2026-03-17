<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $articles = Article::published()->orderByDesc('updated_at')->get();
        $categories = Category::all();

        $content = view('sitemap', compact('articles', 'categories'))->render();

        return response($content)->header('Content-Type', 'application/xml');
    }
}
