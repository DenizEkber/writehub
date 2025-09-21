@extends('layouts.app')

@section('title', 'Dashboard - WriteHub')
@section('description', 'Your personal reading dashboard on WriteHub')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-800">
    <!-- Dashboard Header -->
    <div class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Welcome back, {{ auth()->user()->name }}!</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">Discover great content and manage your reading list</p>
                </div>
                <a href="{{ route('articles.index') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span>Explore Articles</span>
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Content Grid -->
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Bookmarked Articles -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Your Bookmarks</h2>
                        <span class="text-sm text-gray-500">{{ $bookmarkedArticles->count() }} articles</span>
                    </div>
                    
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($bookmarkedArticles->take(5) as $article)
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                                            <a href="{{ route('articles.show', $article) }}" class="hover:text-primary-600">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            by {{ $article->user->name }} in {{ $article->category->name }}
                                        </p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span>{{ $article->published_at ? $article->published_at->diffForHumans() : $article->created_at->diffForHumans() }}</span>
                                            <span>{{ $article->reading_time }} min read</span>
                                            <span>{{ $article->views_count ?? 0 }} views</span>
                                        </div>
                                        
                                        @if($article->excerpt)
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                                                {{ Str::limit($article->excerpt, 120) }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="ml-4 flex space-x-2">
                                        <button class="text-yellow-500 hover:text-yellow-600" title="Bookmarked">
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                <path d="M17 3H7c-1.1 0-2 .9-2 2v16l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No bookmarks yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Start bookmarking articles you want to read later.</p>
                                <div class="mt-6">
                                    <a href="{{ route('articles.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                                        Explore Articles
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    
                    @if($bookmarkedArticles->count() > 5)
                        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="/bookmarks" class="text-sm text-primary-600 hover:text-primary-700">
                                View all {{ $bookmarkedArticles->count() }} bookmarks →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Recommended Articles -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recommended for You</h2>
                    </div>
                    
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($recommendedArticles as $article)
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                                            <a href="{{ route('articles.show', $article) }}" class="hover:text-primary-600">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            by {{ $article->user->name }} in {{ $article->category->name }}
                                        </p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span>{{ $article->published_at->diffForHumans() }}</span>
                                            <span>{{ $article->reading_time }} min read</span>
                                        </div>
                                        
                                        @if($article->excerpt)
                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                                                {{ Str::limit($article->excerpt, 120) }}
                                            </p>
                                        @endif
                                        
                                        <!-- Tags -->
                                        @if($article->tags->count() > 0)
                                            <div class="flex flex-wrap gap-1 mt-2">
                                                @foreach($article->tags->take(3) as $tag)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                        {{ $tag->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4 flex space-x-2">
                                        <button class="text-gray-400 hover:text-yellow-500" title="Bookmark">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No recommendations yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Start reading and liking articles to get personalized recommendations.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Following -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Following</h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        @forelse($following as $author)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-primary-600">
                                        {{ substr($author->name, 0, 2) }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                                        <a href="{{ route('users.show', $author) }}" class="hover:text-primary-600">
                                            {{ $author->name }}
                                        </a>
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $author->published_articles_count }} articles</p>
                                </div>
                                <form action="/users/{{ $author->id }}/unfollow" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-gray-400 hover:text-red-500">
                                        Unfollow
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                                <p class="text-sm text-gray-500 mt-2">Not following anyone yet</p>
                                <a href="{{ route('articles.index') }}" class="text-xs text-primary-600 hover:text-primary-700 mt-1 inline-block">
                                    Discover authors
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recently Liked -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recently Liked</h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        @forelse($likedArticles->take(5) as $article)
                            <div class="flex items-start space-x-3">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                        <a href="{{ route('articles.show', $article) }}" class="hover:text-primary-600">
                                            {{ Str::limit($article->title, 50) }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        by {{ $article->user->name }}
                                    </p>
                                </div>
                                <div class="text-red-500">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                    </svg>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No liked articles yet</p>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                    </div>
                    
                    <div class="p-6 space-y-3">
                        <a href="{{ route('articles.index') }}" class="flex items-center space-x-3 p-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>Explore Articles</span>
                        </a>
                        <a href="{{ route('search') }}" class="flex items-center space-x-3 p-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Search Articles</span>
                        </a>
                        <a href="/bookmarks" class="flex items-center space-x-3 p-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors">
                            <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            <span>My Bookmarks ({{ $bookmarkedArticles->count() }})</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 p-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Edit Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
