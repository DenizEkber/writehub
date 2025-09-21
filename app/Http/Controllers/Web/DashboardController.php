<?php

// app/Http/Controllers/Web/DashboardController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isAuthor()) {
            return $this->authorDashboard();
        } else {
            return $this->readerDashboard();
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_comments' => Comment::count(),
            'pending_comments' => Comment::where('is_approved', false)->count(),
        ];

        $recentArticles = Article::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $topAuthors = User::withCount('publishedArticles')
            ->where('role', '!=', 'reader')
            ->orderBy('published_articles_count', 'desc')
            ->limit(5)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard.admin', compact('stats', 'recentArticles', 'topAuthors', 'recentUsers'));
    }

    private function authorDashboard()
    {
        $user = Auth::user();

        $stats = [
            'total_articles' => $user->articles()->count(),
            'published_articles' => $user->publishedArticles()->count(),
            'draft_articles' => $user->articles()->where('status', 'draft')->count(),
            'total_views' => $user->articles()->sum('views_count'),
            'total_likes' => $user->articles()->sum('likes_count'),
            'followers_count' => $user->followers()->count(),
        ];

        $recentArticles = $user->articles()
            ->with(['category', 'tags'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $popularArticles = $user->publishedArticles()
            ->orderBy('views_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.author', compact('stats', 'recentArticles', 'popularArticles'));
    }

    private function readerDashboard()
    {
        $user = Auth::user();

        $bookmarkedArticles = $user->bookmarks()
            ->with(['article.user', 'article.category'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->pluck('article');

        $likedArticles = $user->likes()
            ->with(['likeable.user', 'likeable.category'])
            ->where('likeable_type', Article::class)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->pluck('likeable');

        $following = $user->following()
            ->withCount('publishedArticles')
            ->get();

        $recommendedArticles = Article::published()
            ->whereHas('user', function ($query) use ($user) {
                $query->whereIn('id', $user->following->pluck('id'));
            })
            ->with(['user', 'category'])
            ->orderBy('published_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.reader', compact(
            'bookmarkedArticles',
            'likedArticles',
            'following',
            'recommendedArticles'
        ));
    }
}