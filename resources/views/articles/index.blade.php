@extends('layouts.app')

@section('title', 'All Articles - WriteHub')
@section('description', 'Browse all articles on WriteHub and discover amazing content from our community of writers.')

@section('content')
<!-- Header Section -->
<section class="bg-gradient-to-r from-primary-600 to-teal-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4">All Articles</h1>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                Discover amazing stories, insights, and knowledge from our community of writers
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-md mx-auto">
                <form action="/search" method="GET" class="flex">
                    <input type="text" 
                           name="q" 
                           placeholder="Search articles..." 
                           value="{{ request('q') }}"
                           class="flex-1 px-4 py-3 rounded-l-lg border-0 focus:ring-2 focus:ring-white focus:outline-none">
                    <button type="submit" 
                            class="bg-white text-primary-600 px-6 py-3 rounded-r-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Filters -->
<section class="bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <!-- Sort Options -->
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Sort by:</span>
                <div class="flex space-x-2">
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" 
                       class="px-3 py-1 text-sm rounded-full {{ request('sort', 'latest') == 'latest' ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300' : 'text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400' }} transition-colors">
                        Latest
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" 
                       class="px-3 py-1 text-sm rounded-full {{ request('sort') == 'popular' ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300' : 'text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400' }} transition-colors">
                        Popular
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'trending']) }}" 
                       class="px-3 py-1 text-sm rounded-full {{ request('sort') == 'trending' ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300' : 'text-gray-600 hover:text-primary-600 dark:text-gray-400 dark:hover:text-primary-400' }} transition-colors">
                        Trending
                    </a>
                </div>
            </div>
            
            <!-- View Toggle -->
            <div class="flex items-center space-x-2" x-data="{ view: '{{ request('view', 'grid') }}' }">
                <button @click="view = 'grid'; window.location.href = '{{ request()->fullUrlWithQuery(['view' => 'grid']) }}'" 
                        :class="view === 'grid' ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-300'"
                        class="p-2 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </button>
                <button @click="view = 'list'; window.location.href = '{{ request()->fullUrlWithQuery(['view' => 'list']) }}'" 
                        :class="view === 'list' ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-300'"
                        class="p-2 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Articles Grid/List -->
<section class="py-12 bg-gray-50 dark:bg-gray-800 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($articles->count() > 0)
            <!-- Grid View -->
            @if(request('view', 'grid') === 'grid')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($articles as $article)
                <article class="card-hover bg-white dark:bg-gray-900 rounded-xl shadow-sm overflow-hidden">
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
            
            <!-- List View -->
            @else
            <div class="space-y-6">
                @foreach($articles as $article)
                <article class="flex space-x-6 p-6 bg-white dark:bg-gray-900 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex-shrink-0">
                        @if($article->featured_image)
                        <div class="w-32 h-24 bg-cover bg-center rounded-lg" style="background-image: url('/storage/{{ $article->featured_image }}')"></div>
                        @else
                        <div class="w-32 h-24 bg-gradient-to-r from-primary-400 to-teal-500 rounded-lg flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ substr($article->title, 0, 1) }}</span>
                        </div>
                        @endif
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full" 
                                  style="background-color: {{ $article->category->color }}20; color: {{ $article->category->color }}">
                                {{ $article->category->name }}
                            </span>
                            <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $article->reading_time }} min read</span>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                            <a href="/articles/{{ $article->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                {{ $article->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $article->excerpt }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                                     alt="{{ $article->user->name }}" 
                                     class="w-10 h-10 rounded-full">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $article->user->name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $article->published_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-6 text-sm text-gray-500 dark:text-gray-400">
                                <span class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>{{ $article->views_count }}</span>
                                </span>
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
            @endif
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $articles->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">No Articles Found</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-md mx-auto">
                    We couldn't find any articles matching your criteria. Try adjusting your search or browse all articles.
                </p>
                <a href="/articles" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-colors">
                    Browse All Articles
                </a>
            </div>
        @endif
    </div>
</section>
@endsection