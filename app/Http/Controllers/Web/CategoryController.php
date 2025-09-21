<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Article;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('publishedArticles')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $articles = $category->publishedArticles()
            ->with(['user', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('categories.show', compact('category', 'articles'));
    }
}