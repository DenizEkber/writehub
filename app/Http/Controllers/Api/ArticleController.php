<?php

// app/Http/Controllers/Api/ArticleController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        $articles = Article::published()
            ->with(['user:id,name,avatar', 'category:id,name,slug,color', 'tags:id,name,slug'])
            ->orderBy('published_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }

    public function show(Article $article): JsonResponse
    {
        if (!$article->isPublished()) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }

        $article->load(['user:id,name,avatar,bio', 'category', 'tags']);
        $article->increment('views_count');

        // Get related articles
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->with(['user:id,name,avatar', 'category:id,name,color'])
            ->limit(3)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'article' => $article,
                'related_articles' => $relatedArticles
            ]
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
        ]);

        $article = $request->user()->articles()->create($validated);

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        $article->load(['user:id,name,avatar', 'category', 'tags']);

        return response()->json([
            'success' => true,
            'message' => 'Article created successfully',
            'data' => $article
        ], 201);
    }

    public function update(Request $request, Article $article): JsonResponse
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
        ]);

        $article->update($validated);

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        $article->load(['user:id,name,avatar', 'category', 'tags']);

        return response()->json([
            'success' => true,
            'message' => 'Article updated successfully',
            'data' => $article
        ]);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->authorize('delete', $article);

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article deleted successfully'
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        $category = $request->get('category');
        $tag = $request->get('tag');

        $articles = Article::published()
            ->with(['user:id,name,avatar', 'category:id,name,slug,color', 'tags:id,name,slug'])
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
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }

    public function like(Article $article): JsonResponse
    {
        $user = auth()->user();
        
        if ($user->hasLiked($article)) {
            $user->likes()->where('likeable_type', Article::class)
                         ->where('likeable_id', $article->id)
                         ->delete();
            
            $article->decrement('likes_count');
            $liked = false;
        } else {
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
            'likes_count' => $article->fresh()->likes_count
        ]);
    }

    public function bookmark(Article $article): JsonResponse
    {
        $user = auth()->user();
        
        if ($user->hasBookmarked($article)) {
            $user->bookmarks()->where('article_id', $article->id)->delete();
            $bookmarked = false;
        } else {
            $user->bookmarks()->create(['article_id' => $article->id]);
            $bookmarked = true;
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked
        ]);
    }
}
