<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $articles = $category->publishedArticles()->with('category')->paginate(12);
        $categories = Category::withCount(['articles' => fn($q) => $q->published()])->get();

        return view('blog.category', compact('category', 'articles', 'categories'));
    }
}
