@extends('layouts.app')

@section('title', 'Categories - WriteHub')
@section('description', 'Browse all categories on WriteHub and discover articles by topic')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-800 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Categories</h1>
            <p class="text-gray-600 dark:text-gray-400">Discover articles organized by topics and interests</p>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm p-6 card-hover">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 bg-{{ $category->color ?? 'primary' }}-100 rounded-lg flex items-center justify-center">
                            <span class="text-{{ $category->color ?? 'primary' }}-600 font-bold text-lg">
                                {{ substr($category->name, 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('search', ['category' => $category->slug]) }}" class="hover:text-primary-600">
                                    {{ $category->name }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-500">
                                {{ $category->published_articles_count }} articles
                            </p>
                        </div>
                    </div>
                    
                    @if($category->description)
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">
                            {{ Str::limit($category->description, 100) }}
                        </p>
                    @endif
                    
                    <a href="{{ route('search', ['category' => $category->slug]) }}" 
                       class="inline-flex items-center text-primary-600 hover:text-primary-700 text-sm font-medium">
                        Browse Articles
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>

        @if($categories->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No categories yet</h3>
                <p class="mt-1 text-sm text-gray-500">Categories will appear here once they are created.</p>
            </div>
        @endif
    </div>
</div>
@endsection
