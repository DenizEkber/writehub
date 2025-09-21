@extends('layouts.app')

@section('title', $user->name . ' - WriteHub')
@section('description', 'Read articles by ' . $user->name . ' on WriteHub.')

@section('content')
<!-- Profile Header -->
<section class="bg-gradient-to-r from-primary-600 to-teal-600 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
            <!-- Avatar -->
            <div class="flex-shrink-0">
                <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=200' }}" 
                     alt="{{ $user->name }}" 
                     class="w-32 h-32 rounded-full border-4 border-white shadow-lg">
            </div>
            
            <!-- User Info -->
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-2">{{ $user->name }}</h1>
                
                @if($user->bio)
                <p class="text-xl text-blue-100 mb-4">{{ $user->bio }}</p>
                @endif
                
                <div class="flex flex-wrap justify-center md:justify-start gap-6 text-blue-100 mb-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">{{ $stats['articles_count'] }}</div>
                        <div class="text-sm">Articles</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">{{ number_format($stats['followers_count']) }}</div>
                        <div class="text-sm">Followers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">{{ number_format($stats['total_views']) }}</div>
                        <div class="text-sm">Views</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-white">{{ number_format($stats['total_likes']) }}</div>
                        <div class="text-sm">Likes</div>
                    </div>
                </div>
                
                <!-- Actions -->
                @auth
                    @if(auth()->id() !== $user->id)
                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        @if(auth()->user()->isFollowing($user))
                        <form action="/users/{{ $user->id }}/unfollow" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-3 bg-white bg-opacity-20 text-white border border-white rounded-lg hover:bg-white hover:text-primary-600 transition-all">
                                Following
                            </button>
                        </form>
                        @else
                        <form action="/users/{{ $user->id }}/follow" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-3 bg-white text-primary-600 rounded-lg hover:bg-gray-100 transition-colors">
                                Follow
                            </button>
                        </form>
                        @endif
                        
                        <button type="button" onclick="shareProfile()" class="px-6 py-3 border border-white text-white rounded-lg hover:bg-white hover:text-primary-600 transition-all">
                            Share Profile
                        </button>
                    </div>
                    @else
                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <a href="/profile/edit" class="px-6 py-3 bg-white text-primary-600 rounded-lg hover:bg-gray-100 transition-colors">
                            Edit Profile
                        </a>
                        <a href="/dashboard" class="px-6 py-3 border border-white text-white rounded-lg hover:bg-white hover:text-primary-600 transition-all">
                            Dashboard
                        </a>
                    </div>
                    @endif
                @endauth
                
                <!-- Join Date -->
                <p class="text-sm text-blue-200 mt-4">
                    Member since {{ $user->created_at->format('F Y') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Profile Content -->
<section class="py-12 bg-gray-50 dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Navigation Tabs -->
        <div class="mb-8">
            <nav class="flex space-x-8" x-data="{ activeTab: 'articles' }">
                <button @click="activeTab = 'articles'" 
                        :class="activeTab === 'articles' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors">
                    Articles ({{ $articles->total() }})
                </button>
                <button @click="activeTab = 'about'" 
                        :class="activeTab === 'about' ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors">
                    About
                </button>
            </nav>
        </div>
        
        <!-- Tab Content -->
        <div x-data="{ activeTab: 'articles' }">
            <!-- Articles Tab -->
            <div x-show="activeTab === 'articles'" x-transition>
                @if($articles->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($articles as $article)
                    <article class="card-hover bg-white dark:bg-gray-900 rounded-lg shadow-sm overflow-hidden">
                        @if($article->featured_image)
                        <div class="aspect-video bg-cover bg-center" style="background-image: url('/storage/{{ $article->featured_image }}')"></div>
                        @else
                        <div class="aspect-video bg-gradient-to-r from-primary-400 to-teal-500 flex items-center justify-center">
                            <span class="text-white text-3xl font-bold">{{ substr($article->title, 0, 1) }}</span>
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
                            
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                                <a href="/articles/{{ $article->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3 text-sm">{{ $article->excerpt }}</p>
                            
                            <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                                <span>{{ $article->published_at->diffForHumans() }}</span>
                                
                                <div class="flex items-center space-x-4">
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
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $articles->links() }}
                </div>
                @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No articles published yet</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        @if(auth()->check() && auth()->id() === $user->id)
                        Start sharing your thoughts and stories with the world.
                        @else
                        {{ $user->name }} hasn't published any articles yet.
                        @endif
                    </p>
                    @if(auth()->check() && auth()->id() === $user->id && auth()->user()->isAuthor())
                    <div class="mt-4">
                        <a href="/articles/create" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            Write Your First Article
                        </a>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            
            <!-- About Tab -->
            <div x-show="activeTab === 'about'" x-transition>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- About Section -->
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">About {{ $user->name }}</h2>
                            
                            @if($user->bio)
                            <p class="text-gray-700 dark:text-gray-300 mb-6 leading-relaxed">{{ $user->bio }}</p>
                            @else
                            <p class="text-gray-500 dark:text-gray-400 mb-6 italic">
                                @if(auth()->check() && auth()->id() === $user->id)
                                Add a bio to tell people about yourself.
                                @else
                                {{ $user->name }} hasn't added a bio yet.
                                @endif
                            </p>
                            @endif
                            
                            <!-- Additional Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Member Since</h3>
                                    <p class="text-gray-900 dark:text-white">{{ $user->created_at->format('F j, Y') }}</p>
                                </div>
                                
                                @if($user->location)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Location</h3>
                                    <p class="text-gray-900 dark:text-white">{{ $user->location }}</p>
                                </div>
                                @endif
                                
                                @if($user->website)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Website</h3>
                                    <a href="{{ $user->website }}" target="_blank" class="text-primary-600 dark:text-primary-400 hover:underline">
                                        {{ parse_url($user->website, PHP_URL_HOST) }}
                                    </a>
                                </div>
                                @endif
                                
                                @if($user->social_links && is_array($user->social_links))
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Social</h3>
                                    <div class="flex space-x-3">
                                        @foreach($user->social_links as $platform => $url)
                                        <a href="{{ $url }}" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                                            <span class="sr-only">{{ ucfirst($platform) }}</span>
                                            @if($platform === 'twitter')
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                            </svg>
                                            @elseif($platform === 'linkedin')
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                            </svg>
                                            @elseif($platform === 'github')
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                            </svg>
                                            @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                            </svg>
                                            @endif
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Sidebar -->
                    <div class="space-y-6">
                        <!-- Writing Stats -->
                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Writing Stats</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Articles Published</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $stats['articles_count'] }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Total Views</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_views']) }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Total Likes</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_likes']) }}</span>
                                </div>
                                @if($stats['articles_count'] > 0)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Avg. Views per Article</span>
                                    <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($stats['total_views'] / $stats['articles_count']) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Most Popular Article -->
                        @if($articles->count() > 0)
                        @php $popularArticle = $articles->sortByDesc('views_count')->first(); @endphp
                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Most Popular Article</h3>
                            <div class="space-y-3">
                                <h4 class="font-medium text-gray-900 dark:text-white line-clamp-2">
                                    <a href="/articles/{{ $popularArticle->slug }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                                        {{ $popularArticle->title }}
                                    </a>
                                </h4>
                                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>{{ $popularArticle->views_count }} views</span>
                                    </span>
                                    <span class="flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                        <span>{{ $popularArticle->likes_count }} likes</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Achievement Badges -->
                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Achievements</h3>
                            <div class="space-y-3">
                                @if($stats['articles_count'] >= 1)
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">First Article</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Published your first article</p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($stats['articles_count'] >= 5)
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">Prolific Writer</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Published 5+ articles</p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($stats['total_views'] >= 1000)
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">Popular Content</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">1000+ total views</p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($stats['followers_count'] >= 10)
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-400 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75 M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">Community Builder</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">10+ followers</p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($stats['articles_count'] === 0)
                                <p class="text-sm text-gray-500 dark:text-gray-400 italic">Achievements will appear as you publish content and grow your audience.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function shareProfile() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $user->name }} - WriteHub',
                text: 'Check out {{ $user->name }}\'s profile on WriteHub',
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Profile link copied to clipboard!');
            });
        }
    }
</script>
@endpush
@endsection