@extends('layouts.app')

@section('title', 'Search - WriteHub')
@section('description', 'Search for articles, authors, and topics on WriteHub.')

@section('content')
<!-- Search Header -->
<section class="bg-gradient-to-r from-primary-600 to-teal-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">Search Articles</h1>
            <p class="text-xl text-blue-100">Find the perfect content for you</p>
        </div>
        
        <!-- Search Form -->
        <form action="/search" method="GET" class="max-w-2xl mx-auto">
            <div class="flex">
                <input type="text" 
                       name="q" 
                       placeholder="Search for articles, topics, or authors..." 
                       value="{{ request('q') }}"
                       class="flex-1 px-6 py-4 text-lg rounded-l-lg border-0 focus:ring-2 focus:ring-white focus:outline-none">
                <button type="submit" 
                        class="bg-white text-primary-600 px-8 py-4 rounded-r-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Filters & Results -->
<section class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:w-1/4">
                <div class="bg-white dark:bg-gray-900 rounded-lg p-6 shadow-sm sticky top-24">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Filters</h3>
                    
                    <!-- Categories Filter -->
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Categories</h4>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="category" 
                                       value=""
                                       {{ !request('category') ? 'checked' : '' }}
                                       onchange="updateSearch()"
                                       class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">All Categories</span>
                            </label>
                            @foreach($categories as $category)
                            <label class="flex items-center">
                                <input type="radio" 
                                       name="category" 
                                       value="{{ $category->slug }}"
                                       {{ request('category') === $category->slug ? 'checked' : '' }}
                                       onchange="updateSearch()"
                                       class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300 flex items-center">
                                    <span class="w-3 h-3 rounded-full mr-2" style="background-color: {{ $category->color }}"></span>
                                    {{ $category->name }}
                                    <span class="ml-auto text-xs text-gray-500">({{ $category->published_articles_count }})</span>
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Tags Filter -->
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Popular Tags</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tagItem)
                            <button type="button" 
                                    onclick="toggleTag('{{ $tagItem->slug }}')"
                                    class="tag-filter px-3 py-1 text-xs rounded-full transition-colors {{ request('tag') === $tagItem->slug ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700' }}">
                                #{{ $tagItem->name }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Clear Filters -->
                    @if(request('category') || request('tag'))
                    <button onclick="clearFilters()" 
                            class="w-full px-4 py-2 text-sm text-gray-600 dark:text-gray-400 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                        Clear All Filters
                    </button>
                    @endif
                </div>
            </aside>
            
            <!-- Results -->
            <main class="lg:w-3/4">
                <!-- Results Header -->
                <div class="flex items-center justify-between mb-6">
                    <div>
                        @if(request('q') || request('category') || request('tag'))
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Search Results
                            @if(request('q'))
                            for "{{ request('q') }}"
                            @endif
                        </h2>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">
                            {{ $articles->total() }} article{{ $articles->total() !== 1 ? 's' : '' }} found
                            @if(request('category'))
                            in {{ $categories->firstWhere('slug', request('category'))->name ?? 'Unknown Category' }}
                            @endif
                            @if(request('tag'))
                            tagged with #{{ $tags->firstWhere('slug', request('tag'))->name ?? request('tag') }}
                            @endif
                        </p>
                        @else
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Browse Articles</h2>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Discover amazing content from our community</p>
                        @endif
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Sort by:</span>
                        <select onchange="updateSort(this.value)" 
                                class="text-sm border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="trending" {{ request('sort') === 'trending' ? 'selected' : '' }}>Trending</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </div>
                </div>
                
                <!-- Articles Results -->
                @if($articles->count() > 0)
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
                                <span class="text-gray-500 dark:text-gray-400 text-xs">{{ $article->published_at->diffForHumans() }}</span>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                                <a href="/articles/{{ $article->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $article->excerpt }}</p>
                            
                            <!-- Tags -->
                            @if($article->tags->count() > 0)
                            <div class="flex flex-wrap gap-1 mb-3">
                                @foreach($article->tags->take(3) as $tag)
                                <span class="inline-block px-2 py-1 text-xs bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 rounded">
                                    #{{ $tag->name }}
                                </span>
                                @endforeach
                                @if($article->tags->count() > 3)
                                <span class="text-xs text-gray-500 dark:text-gray-400">+{{ $article->tags->count() - 3 }} more</span>
                                @endif
                            </div>
                            @endif
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $article->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($article->user->name) }}" 
                                         alt="{{ $article->user->name }}" 
                                         class="w-8 h-8 rounded-full">
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $article->user->name }}</span>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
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
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $articles->appends(request()->query())->links() }}
                </div>
                
                @else
                <!-- No Results -->
                <div class="text-center py-12">
                    <svg class="w-24 h-24 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">No Articles Found</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-md mx-auto">
                        @if(request('q'))
                        We couldn't find any articles matching "{{ request('q') }}". Try different keywords or browse by category.
                        @else
                        No articles match your current filters. Try adjusting your search criteria.
                        @endif
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @if(request('q') || request('category') || request('tag'))
                        <button onclick="clearFilters()" 
                                class="px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            Clear Filters
                        </button>
                        @endif
                        <a href="/articles" class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                            Browse All Articles
                        </a>
                    </div>
                </div>
                @endif
            </main>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function updateSearch() {
        const params = new URLSearchParams(window.location.search);
        const categoryInput = document.querySelector('input[name="category"]:checked');
        
        if (categoryInput && categoryInput.value) {
            params.set('category', categoryInput.value);
        } else {
            params.delete('category');
        }
        
        window.location.search = params.toString();
    }
    
    function toggleTag(tagSlug) {
        const params = new URLSearchParams(window.location.search);
        
        if (params.get('tag') === tagSlug) {
            params.delete('tag');
        } else {
            params.set('tag', tagSlug);
        }
        
        window.location.search = params.toString();
    }
    
    function updateSort(sortValue) {
        const params = new URLSearchParams(window.location.search);
        params.set('sort', sortValue);
        window.location.search = params.toString();
    }
    
    function clearFilters() {
        const params = new URLSearchParams();
        const query = new URLSearchParams(window.location.search).get('q');
        
        if (query) {
            params.set('q', query);
        }
        
        window.location.search = params.toString();
    }
</script>
@endpush
@endsection