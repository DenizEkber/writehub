<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggle($articleId): JsonResponse
    {
        $user = Auth::user();
        $article = Article::findOrFail($articleId);
        
        $existingBookmark = $user->bookmarks()
            ->where('article_id', $article->id)
            ->first();

        if ($existingBookmark) {
            // Remove bookmark
            $existingBookmark->delete();
            $bookmarked = false;
            $message = 'Article removed from bookmarks';
        } else {
            // Add bookmark
            $user->bookmarks()->create([
                'article_id' => $article->id,
            ]);
            $bookmarked = true;
            $message = 'Article bookmarked successfully';
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
            'message' => $message
        ]);
    }
}