<?php
// app/Http/Controllers/Web/UserController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        $articles = $user->publishedArticles()
            ->with(['category', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        $stats = [
            'articles_count' => $user->publishedArticles()->count(),
            'followers_count' => $user->followers()->count(),
            'following_count' => $user->following()->count(),
            'total_views' => $user->publishedArticles()->sum('views_count'),
            'total_likes' => $user->publishedArticles()->sum('likes_count'),
        ];

        return view('users.show', compact('user', 'articles', 'stats'));
    }

    public function follow(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'You cannot follow yourself!');
        }

        Auth::user()->following()->syncWithoutDetaching([$user->id]);

        return back()->with('success', "You are now following {$user->name}!");
    }

    public function unfollow(User $user)
    {
        Auth::user()->following()->detach($user->id);

        return back()->with('success', "You have unfollowed {$user->name}!");
    }
}