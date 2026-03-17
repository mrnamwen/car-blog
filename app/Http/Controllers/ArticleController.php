<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->paginate(12);

        $categories = Category::withCount(['articles' => fn($q) => $q->published()])->get();

        return view('blog.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        abort_unless($article->published_at, 404);

        $relatedArticles = $article->relatedArticles(4);
        $categories = Category::withCount(['articles' => fn($q) => $q->published()])->get();

        return view('blog.show', compact('article', 'relatedArticles', 'categories'));
    }
}
