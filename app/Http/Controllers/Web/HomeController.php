<?php
// app/Http/Controllers/Web/HomeController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArticles = Article::published()
            ->featured()
            ->with(['user', 'category', 'tags'])
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        $latestArticles = Article::published()
            ->with(['user', 'category', 'tags'])
            ->orderBy('published_at', 'desc')
            ->limit(12)
            ->get();

        $trendingTags = Tag::withCount('publishedArticles')
            ->orderBy('published_articles_count', 'desc')
            ->limit(10)
            ->get();

        $topAuthors = User::withCount('publishedArticles')
            ->where('role', '!=', 'reader')
            ->orderBy('published_articles_count', 'desc')
            ->limit(6)
            ->get();

        return view('home', compact(
            'featuredArticles',
            'latestArticles', 
            'trendingTags',
            'topAuthors'
        ));
    }

    public function search()
    {
        $query = request('q');
        $category = request('category');
        $tag = request('tag');

        $articles = Article::published()
            ->with(['user', 'category', 'tags'])
            ->when($query, function ($q) use ($query) {
                return $q->search($query);
            })
            ->when($category, function ($q) use ($category) {
                return $q->byCategory($category);
            })
            ->when($tag, function ($q) use ($tag) {
                return $q->byTag($tag);
            })
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        $categories = Category::withCount('publishedArticles')
            ->orderBy('name')
            ->get();

        $tags = Tag::withCount('publishedArticles')
            ->orderBy('published_articles_count', 'desc')
            ->limit(20)
            ->get();

        return view('search', compact('articles', 'categories', 'tags', 'query', 'category', 'tag'));
    }
}