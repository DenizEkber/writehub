@extends('layouts.app')

@section('title', 'WriteHub - Share Your Story')
@section('description', 'Discover amazing stories, insightful articles, and connect with passionate writers on WriteHub - the modern blogging platform.')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-teal-600">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="text-center">
            <h1 class="text-4xl lg:text-6xl font-bold text-white mb-6 animate-fade-in">
                Share Your <span class="text-yellow-300">Story</span>
            </h1>
            <p class="text-xl lg:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto animate-slide-up">
                Join a community of passionate writers and curious readers. Discover amazing content, share your thoughts, and connect with like-minded people.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up">
                @auth
                    @if(auth()->user()->isAuthor())
                        <a href="/articles/create" class="bg-white text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                            Write Your First Article
                        </a>
                    @endif
                    <a href="/articles" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-primary-600 transition-all">
                        Explore Articles
                    </a>
                @else
                    <a href="/register" class="bg-white text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                        Get Started Free
                    </a>
                    <a href="/articles" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-primary-600 transition-all">
                        Browse Articles
                    </a>
                @endauth
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-yellow-300 rounded-full opacity-20 animate-bounce-gentle"></div>
        <div class="absolute bottom-20 right-10 w-16 h-16 bg-teal-300 rounded-full opacity-20 animate-bounce-gentle" style="animation-delay: 1s;"></div>
        <div class="absolute top-40 right-20 w-12 h-12 bg-white rounded-full opacity-10 animate-bounce-gentle" style="animation-delay: 2s;"></div>
    </div>
</section>

<!-- Featured Articles -->
@if($featuredArticles->count() > 0)
<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">Featured Stories</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400">Hand-picked articles from our community</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredArticles as $article)
            <article class="card-hover bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                @if($article->featured_image)
                <div class="aspect-video bg-cover bg-center" style="background-image: url('/storage/{{ $article->featured_image }}')"></div>
                @else
                <div class="aspect-video bg-gradient-to-r from-primary-400 to-teal-500 flex items-center justify-center">
                    <span class="text-white text-4xl font-bold">{{ substr($article->title, 0, 1) }}</span>
                </div>
                @endif
                
                <div class="p-6">
                    <div class="flex items-center mb-3">
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full" 
                              style="background-color: {{ $article->category->color }}20; color: {{ $article->category->color }}">
                            {{ $article->category->name }}
                        </span>
                        <span class="text-gray-500 dark:text-gray-400 text-sm ml-auto">
                            {{ $article->reading_time }} min read
                        </span>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                        <a href="/articles/{{ $article->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            {{ $article->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">{{ $article->excerpt }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                                 alt="{{ $article->user->name }}" 
                                 class="w-8 h-8 rounded-full">
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $article->user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $article->published_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                <span>{{ $article->likes_count }}</span>
                            </span>
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span>{{ $article->comments_count }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Articles -->
<section class="py-16 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">Latest Articles</h2>
                <p class="text-xl text-gray-600 dark:text-gray-400">Fresh content from our writers</p>
            </div>
            <a href="/articles" class="text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 font-semibold flex items-center space-x-1">
                <span>View All</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($latestArticles->take(8) as $article)
            <article class="flex space-x-4 p-6 bg-white dark:bg-gray-900 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                <div class="flex-shrink-0">
                    @if($article->featured_image)
                    <div class="w-20 h-20 bg-cover bg-center rounded-lg" style="background-image: url('/storage/{{ $article->featured_image }}')"></div>
                    @else
                    <div class="w-20 h-20 bg-gradient-to-r from-primary-400 to-teal-500 rounded-lg flex items-center justify-center">
                        <span class="text-white text-xl font-bold">{{ substr($article->title, 0, 1) }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded" 
                              style="background-color: {{ $article->category->color }}20; color: {{ $article->category->color }}">
                            {{ $article->category->name }}
                        </span>
                        <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $article->reading_time }} min</span>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 line-clamp-2">
                        <a href="/articles/{{ $article->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                            {{ $article->title }}
                        </a>
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-2 line-clamp-2">{{ Str::limit($article->excerpt, 100) }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                                 alt="{{ $article->user->name }}" 
                                 class="w-6 h-6 rounded-full">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $article->user->name }}</span>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $article->published_at->diffForHumans() }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Trending Tags -->
@if($trendingTags->count() > 0)
<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">Trending Topics</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400">Popular tags in our community</p>
        </div>
        
        <div class="flex flex-wrap justify-center gap-3">
            @foreach($trendingTags as $tag)
            <a href="/articles?tag={{ $tag->slug }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-primary-100 dark:hover:bg-primary-900 text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 rounded-full text-sm font-medium transition-colors">
                #{{ $tag->name }}
                <span class="ml-2 text-xs bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded-full">{{ $tag->published_articles_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Top Authors -->
@if($topAuthors->count() > 0)
<section class="py-16 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">Featured Writers</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400">Meet our community's talented authors</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($topAuthors as $author)
            <div class="card-hover bg-white dark:bg-gray-900 p-6 rounded-lg shadow-sm">
                <div class="flex items-center space-x-4 mb-4">
                    <img src="{{ $author->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($author->name) }}" 
                         alt="{{ $author->name }}" 
                         class="w-16 h-16 rounded-full">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white">
                            <a href="/users/{{ $author->id }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                {{ $author->name }}
                            </a>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $author->published_articles_count }} articles</p>
                    </div>
                </div>
                
                @if($author->bio)
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-3">{{ $author->bio }}</p>
                @endif
                
                <a href="/users/{{ $author->id }}" class="text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 text-sm font-medium">
                    View Profile →
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Newsletter CTA -->
<section class="py-16 bg-gradient-to-r from-primary-600 to-teal-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">Stay Updated</h2>
        <p class="text-xl text-blue-100 mb-8">Get the latest articles and updates delivered to your inbox</p>
        
        <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
            <input type="email" 
                   placeholder="Enter your email" 
                   class="flex-1 px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-white focus:outline-none">
            <button type="submit" 
                    class="bg-white text-primary-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                Subscribe
            </button>
        </form>
        
        <p class="text-blue-100 text-sm mt-4">No spam, unsubscribe at any time</p>
    </div>
</section>
@endsection