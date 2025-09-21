@extends('layouts.app')

@section('title', 'Search - WriteHub')
@section('description', 'Search articles, authors, categories and tags on WriteHub')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-800 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Search Articles</h1>
            
            <!-- Search Form -->
            <form method="GET" action="{{ route('search') }}" class="mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <input type="text" 
                               name="q" 
                               value="{{ $query }}" 
                               placeholder="Search articles, authors, topics..."
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="md:w-48">
                        <select name="category" 
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $category == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->published_articles_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Search Button -->
                    <button type="submit" 
                            class="px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Search</span>
                    </button>
                </div>
            </form>
            
            <!-- Search Results Info -->
            @if($query || $category || $tag)
                <div class="text-gray-600 dark:text-gray-400 mb-6">
                    <p>
                        Showing {{ $articles->total() }} results
                        @if($query)
                            for "<span class="font-semibold text-gray-900 dark:text-white">{{ $query }}</span>"
                        @endif
                        @if($category)
                            in <span class="font-semibold text-gray-900 dark:text-white">{{ $categories->firstWhere('slug', $category)->name ?? $category }}</span>
                        @endif
                        @if($tag)
                            tagged with <span class="font-semibold text-gray-900 dark:text-white">{{ $tag }}</span>
                        @endif
                    </p>
                    
                    <!-- Clear Filters -->
                    <a href="{{ route('search') }}" class="text-primary-600 hover:text-primary-700 text-sm">
                        Clear all filters
                    </a>
                </div>
            @endif
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Search Results -->
            <div class="lg:col-span-3">
                @if($articles->count() > 0)
                    <div class="space-y-6">
                        @foreach($articles as $article)
                            <article class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6 card-hover">
                                <div class="flex items-start space-x-4">
                                    <!-- Featured Image -->
                                    @if($article->featured_image)
                                        <div class="w-24 h-24 flex-shrink-0">
                                            <img src="{{ Storage::url($article->featured_image) }}" 
                                                 alt="{{ $article->title }}"
                                                 class="w-full h-full object-cover rounded-lg">
                                        </div>
                                    @endif
                                    
                                    <!-- Article Content -->
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                                            <span class="px-2 py-1 bg-{{ $article->category->color ?? 'primary' }}-100 text-{{ $article->category->color ?? 'primary' }}-800 rounded-full text-xs font-medium">
                                                {{ $article->category->name }}
                                            </span>
                                            <span>•</span>
                                            <span>{{ $article->published_at->diffForHumans() }}</span>
                                            <span>•</span>
                                            <span>{{ $article->reading_time }} min read</span>
                                        </div>
                                        
                                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                                            <a href="{{ route('articles.show', $article) }}" class="hover:text-primary-600">
                                                {{ $article->title }}
                                            </a>
                                        </h2>
                                        
                                        @if($article->excerpt)
                                            <p class="text-gray-600 dark:text-gray-400 mb-3">
                                                {{ Str::limit($article->excerpt, 150) }}
                                            </p>
                                        @endif
                                        
                                        <!-- Author and Tags -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2 text-sm text-gray-500">
                                                <span>by</span>
                                                <a href="{{ route('users.show', $article->user) }}" class="font-medium text-gray-900 dark:text-white hover:text-primary-600">
                                                    {{ $article->user->name }}
                                                </a>
                                            </div>
                                            
                                            <!-- Tags -->
                                            @if($article->tags->count() > 0)
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($article->tags->take(3) as $articleTag)
                                                        <a href="{{ route('search', ['tag' => $articleTag->slug]) }}" 
                                                           class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 hover:bg-primary-100 hover:text-primary-800">
                                                            #{{ $articleTag->name }}
                                                        </a>
                                                    @endforeach
                                                    @if($article->tags->count() > 3)
                                                        <span class="text-xs text-gray-500">+{{ $article->tags->count() - 3 }} more</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $articles->appends(request()->query())->links() }}
                    </div>
                @else
                    <!-- No Results -->
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No articles found</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            @if($query)
                                No articles match your search for "{{ $query }}".
                            @else
                                Try adjusting your search criteria.
                            @endif
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('articles.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700">
                                Browse All Articles
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Popular Tags -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Popular Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($tags as $popularTag)
                            <a href="{{ route('search', ['tag' => $popularTag->slug]) }}" 
                               class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                      {{ $tag == $popularTag->slug ? 'bg-primary-100 text-primary-800' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }} 
                                      hover:bg-primary-100 hover:text-primary-800">
                                #{{ $popularTag->name }}
                                <span class="ml-1 text-xs text-gray-500">({{ $popularTag->published_articles_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Categories</h3>
                    <div class="space-y-2">
                        @foreach($categories as $cat)
                            <a href="{{ route('search', ['category' => $cat->slug]) }}" 
                               class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors 
                                      {{ $category == $cat->slug ? 'bg-primary-50 text-primary-700' : 'text-gray-700 dark:text-gray-300' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="text-sm text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                                    {{ $cat->published_articles_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
