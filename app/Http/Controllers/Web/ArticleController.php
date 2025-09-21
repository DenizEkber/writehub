<?php

// app/Http/Controllers/Web/ArticleController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()
            ->with(['user', 'category', 'tags'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        if (!$article->isPublished() && (!Auth::check() || Auth::id() !== $article->user_id)) {
            abort(404);
        }

        // Increment view count
        $article->increment('views_count');

        // Load relationships with fresh data
        $article->load(['user', 'category', 'tags', 'likes', 'bookmarks']);

        // Get related articles
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where(function ($query) use ($article) {
                $query->where('category_id', $article->category_id)
                      ->orWhereHas('tags', function ($q) use ($article) {
                          $q->whereIn('tags.id', $article->tags->pluck('id'));
                      });
            })
            ->with(['user', 'category'])
            ->limit(3)
            ->get();

        // Get comments
        $comments = $article->approvedComments()
            ->with(['user', 'approvedReplies.user'])
            ->parents()
            ->orderBy('created_at', 'desc')
            ->get();

        // Get current user's interaction status (fresh from database)
        $userLiked = false;
        $userBookmarked = false;
        
        if (Auth::check()) {
            $userLiked = Auth::user()->freshLikeStatus($article);
            $userBookmarked = Auth::user()->freshBookmarkStatus($article);
        }

        return view('articles.show', compact('article', 'relatedArticles', 'comments', 'userLiked', 'userBookmarked'));
    }

    public function create()
    {
        $this->authorize('create', Article::class);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('articles.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'seo_meta' => 'nullable|array',
        ]);

        $article = Auth::user()->articles()->create($validated);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $article->update(['featured_image' => $path]);
        }

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        return redirect()->route('articles.show', $article)
            ->with('success', 'Article created successfully!');
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('articles.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|max:500',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'seo_meta' => 'nullable|array',
        ]);

        $article->update($validated);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $article->update(['featured_image' => $path]);
        }

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        }

        return redirect()->route('articles.show', $article)
            ->with('success', 'Article updated successfully!');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        // Delete featured image if exists
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }

        $article->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Article deleted successfully!');
    }
}