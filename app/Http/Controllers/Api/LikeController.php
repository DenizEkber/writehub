<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle($articleId): JsonResponse
    {
        $user = Auth::user();
        $article = Article::findOrFail($articleId);
        
        $existingLike = $user->likes()
            ->where('likeable_type', Article::class)
            ->where('likeable_id', $article->id)
            ->first();

        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $article->decrement('likes_count');
            $liked = false;
        } else {
            // Like
            $user->likes()->create([
                'likeable_type' => Article::class,
                'likeable_id' => $article->id,
            ]);
            $article->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $article->fresh()->likes_count ?? 0
        ]);
    }
}