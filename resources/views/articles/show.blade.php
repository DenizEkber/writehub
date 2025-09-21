@extends('layouts.app')

@section('title', $article->title . ' - WriteHub')
@section('description', Str::limit($article->excerpt, 160))

@section('content')
<!-- Reading Progress Bar -->
<div id="reading-progress" class="fixed top-0 left-0 w-0 h-1 bg-gradient-to-r from-primary-500 to-teal-500 z-50 transition-all duration-300"></div>

<!-- Article Header -->
<article class="bg-white dark:bg-gray-900">
    <!-- Hero Section -->
    <header class="relative">
        @if($article->featured_image)
        <div class="aspect-[21/9] bg-cover bg-center relative" style="background-image: url('/storage/{{ $article->featured_image }}')">
            <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        </div>
        @else
        <div class="aspect-[21/9] bg-gradient-to-br from-primary-600 via-primary-700 to-teal-600 relative">
            <div class="absolute inset-0 bg-black bg-opacity-20"></div>
        </div>
        @endif
        
        <!-- Article Meta Overlay -->
        <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
            <div class="max-w-4xl mx-auto">
                <!-- Category & Reading Time -->
                <div class="flex items-center space-x-4 mb-4">
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full" 
                          style="background-color: {{ $article->category->color }}; color: white;">
                        {{ $article->category->name }}
                    </span>
                    <span class="text-white text-sm opacity-90">{{ $article->reading_time }} min read</span>
                    <span class="text-white text-sm opacity-90">{{ $article->published_at->format('M j, Y') }}</span>
                </div>
                
                <!-- Title -->
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 leading-tight">{{ $article->title }}</h1>
                
                <!-- Excerpt -->
                @if($article->excerpt)
                <p class="text-lg md:text-xl opacity-90 mb-6 leading-relaxed">{{ $article->excerpt }}</p>
                @endif
                
                <!-- Author Info -->
                <div class="flex items-center space-x-4">
                    <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                         alt="{{ $article->user->name }}" 
                         class="w-12 h-12 rounded-full border-2 border-white">
                    <div>
                        <h3 class="font-semibold text-lg">
                            <a href="/users/{{ $article->user->id }}" class="hover:text-yellow-300 transition-colors">
                                {{ $article->user->name }}
                            </a>
                        </h3>
                        <p class="text-sm opacity-90">{{ $article->user->bio ?? 'Writer at WriteHub' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Article Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Article Actions -->
        <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-6">
                <!-- Like Button -->
                @auth
                <button type="button" 
                        class="like-btn flex items-center space-x-2 transition-colors hover:text-red-500 dark:hover:text-red-400 {{ $userLiked ? 'text-red-500' : 'text-gray-600 dark:text-gray-400' }}"
                        data-article-id="{{ $article->id }}"
                        data-liked="{{ $userLiked ? 'true' : 'false' }}">
                    <svg class="w-5 h-5" fill="{{ $userLiked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="likes-count">{{ $article->likes_count ?? 0 }}</span>
                </button>
                @else
                <div class="flex items-center space-x-2 text-gray-600 dark:text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span>{{ $article->likes_count }}</span>
                </div>
                @endauth
                
                <!-- Bookmark Button -->
                @auth
                <button type="button" 
                        class="bookmark-btn flex items-center space-x-2 transition-colors hover:text-yellow-500 dark:hover:text-yellow-400 {{ $userBookmarked ? 'text-yellow-500' : 'text-gray-600 dark:text-gray-400' }}"
                        data-article-id="{{ $article->id }}"
                        data-bookmarked="{{ $userBookmarked ? 'true' : 'false' }}">
                    <svg class="w-5 h-5" fill="{{ $userBookmarked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span class="bookmark-text">{{ $userBookmarked ? 'Saved' : 'Save' }}</span>
                </button>
                @endauth
                
                <!-- View Count -->
                <div class="flex items-center space-x-2 text-gray-600 dark:text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span>{{ $article->views_count }} views</span>
                </div>
            </div>
            
            <!-- Share Buttons -->
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-600 dark:text-gray-400">Share:</span>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->title) }}" 
                   target="_blank" 
                   class="text-gray-600 dark:text-gray-400 hover:text-blue-500 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                    </svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank"
                   class="text-gray-600 dark:text-gray-400 hover:text-blue-600 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank"
                   class="text-gray-600 dark:text-gray-400 hover:text-blue-700 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </a>
            </div>
        </div>
        
        <!-- Article Content -->
        <div class="article-content prose-article">
            {!! $article->content !!}
        </div>
        
        <!-- Tags -->
        @if($article->tags->count() > 0)
        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
            <div class="flex flex-wrap gap-2">
                <span class="text-sm text-gray-600 dark:text-gray-400 mr-2">Tags:</span>
                @foreach($article->tags as $tag)
                <a href="/articles?tag={{ $tag->slug }}" 
                   class="inline-flex items-center px-3 py-1 text-sm bg-gray-100 dark:bg-gray-800 hover:bg-primary-100 dark:hover:bg-primary-900 text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 rounded-full transition-colors">
                    #{{ $tag->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Author Card -->
        <div class="mt-12 p-6 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <div class="flex items-start space-x-4">
                <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                     alt="{{ $article->user->name }}" 
                     class="w-16 h-16 rounded-full">
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                        <a href="/users/{{ $article->user->id }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            {{ $article->user->name }}
                        </a>
                    </h3>
                    @if($article->user->bio)
                    <p class="text-gray-600 dark:text-gray-400 mb-3">{{ $article->user->bio }}</p>
                    @endif
                    <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                        <span>{{ $article->user->publishedArticles()->count() }} articles</span>
                        <span>{{ $article->user->followers()->count() }} followers</span>
                    </div>
                    
                    @auth
                        @if(auth()->id() !== $article->user->id)
                        <div class="mt-4">
                            @if(auth()->user()->isFollowing($article->user))
                            <form action="/users/{{ $article->user->id }}/unfollow" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                                    Following
                                </button>
                            </form>
                            @else
                            <form action="/users/{{ $article->user->id }}/follow" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    Follow
                                </button>
                            </form>
                            @endif
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</article>

<!-- Related Articles -->
@if($relatedArticles->count() > 0)
<section class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-8">Related Articles</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedArticles as $related)
            <article class="card-hover bg-white dark:bg-gray-900 rounded-lg shadow-sm overflow-hidden">
                @if($related->featured_image)
                <div class="aspect-video bg-cover bg-center" style="background-image: url('/storage/{{ $related->featured_image }}')"></div>
                @else
                <div class="aspect-video bg-gradient-to-r from-primary-400 to-teal-500 flex items-center justify-center">
                    <span class="text-white text-3xl font-bold">{{ substr($related->title, 0, 1) }}</span>
                </div>
                @endif
                
                <div class="p-6">
                    <div class="flex items-center mb-3">
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded" 
                              style="background-color: {{ $related->category->color }}20; color: {{ $related->category->color }}">
                            {{ $related->category->name }}
                        </span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm ml-auto">{{ $related->reading_time }} min</span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                        <a href="/articles/{{ $related->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            {{ $related->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">{{ $related->excerpt }}</p>
                    
                    <div class="flex items-center space-x-2">
                        <img src="{{ $related->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($related->user->name) }}" 
                             alt="{{ $related->user->name }}" 
                             class="w-6 h-6 rounded-full">
                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $related->user->name }}</span>
                        <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $related->published_at->diffForHumans() }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Comments Section -->
<section class="py-12 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-8">
            Comments ({{ $comments->count() }})
        </h2>
        
        <!-- Comment Form -->
        @auth
        <form action="/articles/{{ $article->id }}/comments" method="POST" class="mb-8 p-6 bg-gray-50 dark:bg-gray-800 rounded-lg">
            @csrf
            <div class="flex items-start space-x-4">
                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                     alt="{{ auth()->user()->name }}" 
                     class="w-10 h-10 rounded-full">
                <div class="flex-1">
                    <textarea name="content" 
                              rows="4" 
                              placeholder="Share your thoughts..." 
                              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 resize-none"
                              required></textarea>
                    <div class="flex justify-end mt-4">
                        <button type="submit" 
                                class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            Post Comment
                        </button>
                    </div>
                </div>
            </div>
        </form>
        @else
        <div class="mb-8 p-6 bg-gray-50 dark:bg-gray-800 rounded-lg text-center">
            <p class="text-gray-600 dark:text-gray-400 mb-4">Sign in to join the discussion</p>
            <a href="/login" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                Sign In
            </a>
        </div>
        @endauth
        
        <!-- Comments List -->
        <div class="space-y-6">
            @foreach($comments as $comment)
            <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                <div class="flex items-start space-x-4">
                    <img src="{{ $comment->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}" 
                         alt="{{ $comment->user->name }}" 
                         class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ $comment->user->name }}</h4>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 mb-3">{{ $comment->content }}</p>
                        
                        <!-- Comment Actions -->
                        <div class="flex items-center space-x-4 text-sm">
                            @auth
                            <button class="text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors reply-btn" 
                                    data-comment-id="{{ $comment->id }}">
                                Reply
                            </button>
                            @endauth
                            
                            @can('delete', $comment)
                            <form action="/comments/{{ $comment->id }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-500 hover:text-red-700 transition-colors"
                                        onclick="return confirm('Are you sure you want to delete this comment?')">
                                    Delete
                                </button>
                            </form>
                            @endcan
                        </div>
                        
                        <!-- Reply Form -->
                        @auth
                        <form action="/articles/{{ $article->id }}/comments" method="POST" class="reply-form mt-4 hidden" data-comment-id="{{ $comment->id }}">
                            @csrf
                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                            <div class="flex items-start space-x-3">
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="w-8 h-8 rounded-full">
                                <div class="flex-1">
                                    <textarea name="content" 
                                              rows="3" 
                                              placeholder="Write a reply..." 
                                              class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 resize-none"
                                              required></textarea>
                                    <div class="flex justify-end space-x-2 mt-2">
                                        <button type="button" class="cancel-reply px-3 py-1 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                                            Cancel
                                        </button>
                                        <button type="submit" class="px-3 py-1 text-sm bg-primary-600 text-white rounded hover:bg-primary-700 transition-colors">
                                            Reply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @endauth
                        
                        <!-- Replies -->
                        @if($comment->approvedReplies->count() > 0)
                        <div class="mt-6 space-y-4">
                            @foreach($comment->approvedReplies as $reply)
                            <div class="flex items-start space-x-3 pl-4 border-l-2 border-gray-200 dark:border-gray-600">
                                <img src="{{ $reply->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($reply->user->name) }}" 
                                     alt="{{ $reply->user->name }}" 
                                     class="w-8 h-8 rounded-full">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <h5 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $reply->user->name }}</h5>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $reply->content }}</p>
                                    
                                    @can('delete', $reply)
                                    <form action="/comments/{{ $reply->id }}" method="POST" class="inline mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-xs text-red-500 hover:text-red-700 transition-colors"
                                                onclick="return confirm('Are you sure you want to delete this reply?')">
                                            Delete
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        @if($comments->isEmpty())
        <div class="text-center py-8">
            <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No comments yet</h3>
            <p class="text-gray-600 dark:text-gray-400">Be the first to share your thoughts on this article.</p>
        </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
    // Like functionality
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Article scripts loaded');
        
        // Setup CSRF token for all AJAX requests
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Like functionality
        const likeBtn = document.querySelector('.like-btn');
        if (likeBtn) {
            likeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Like button clicked');
                
                const articleId = this.getAttribute('data-article-id');
                
                fetch(`/api/articles/${articleId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('Like response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Like response data:', data);
                    if (data.success) {
                        const svg = this.querySelector('svg');
                        const count = this.querySelector('.likes-count');
                        
                        if (data.liked) {
                            this.classList.add('text-red-500');
                            this.classList.remove('text-gray-600', 'dark:text-gray-400');
                            svg.setAttribute('fill', 'currentColor');
                        } else {
                            this.classList.remove('text-red-500');
                            this.classList.add('text-gray-600', 'dark:text-gray-400');
                            svg.setAttribute('fill', 'none');
                        }
                        
                        count.textContent = data.likes_count;
                    }
                })
                .catch(error => {
                    console.error('Like error:', error);
                });
            });
        }
        
        // Bookmark functionality
        const bookmarkBtn = document.querySelector('.bookmark-btn');
        if (bookmarkBtn) {
            bookmarkBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Bookmark button clicked');
                
                const articleId = this.getAttribute('data-article-id');
                
                fetch(`/api/articles/${articleId}/bookmark`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('Bookmark response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Bookmark response data:', data);
                    if (data.success) {
                        const svg = this.querySelector('svg');
                        const span = this.querySelector('.bookmark-text');
                        
                        if (data.bookmarked) {
                            this.classList.add('text-yellow-500');
                            this.classList.remove('text-gray-600', 'dark:text-gray-400');
                            svg.setAttribute('fill', 'currentColor');
                            span.textContent = 'Saved';
                        } else {
                            this.classList.remove('text-yellow-500');
                            this.classList.add('text-gray-600', 'dark:text-gray-400');
                            svg.setAttribute('fill', 'none');
                            span.textContent = 'Save';
                        }
                    }
                })
                .catch(error => {
                    console.error('Bookmark error:', error);
                });
            });
        }
        
        // Reply functionality
        const replyButtons = document.querySelectorAll('.reply-btn');
        const cancelButtons = document.querySelectorAll('.cancel-reply');
        
        replyButtons.forEach(button => {
            button.addEventListener('click', function() {
                console.log('Reply button clicked');
                const commentId = this.getAttribute('data-comment-id');
                console.log('Comment ID:', commentId);
                const replyForm = document.querySelector(`.reply-form[data-comment-id="${commentId}"]`);
                console.log('Reply form found:', replyForm);
                if (replyForm) {
                    replyForm.classList.toggle('hidden');
                }
            });
        });
        
        cancelButtons.forEach(button => {
            button.addEventListener('click', function() {
                const replyForm = this.closest('.reply-form');
                replyForm.classList.add('hidden');
                replyForm.querySelector('textarea').value = '';
            });
        });
    });
</script>
@endpush
@endsection