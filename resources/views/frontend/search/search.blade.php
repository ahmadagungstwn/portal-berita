<x-ui.layout title="Search - MyNewsApp">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.home') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Search</h1>
        <button aria-label="Options"
            class="bg-white w-10 h-10 rounded-xl flex justify-center items-center transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                <circle cx="10" cy="4" r="2" />
                <circle cx="10" cy="10" r="2" />
                <circle cx="10" cy="16" r="2" />
            </svg>
        </button>
    </header>

    <!-- Search Section -->
    <x-ui.search-bar />

    <x-ui.tabs-search />

    <!-- Category Filter -->
    <div class="mt-4">
        <x-ui.category-filter :categories="$categories" />
    </div>

    <!-- Search Results count -->
    <div class="flex justify-between items-center px-4 py-3 text-xs text-gray-500">
        <span>Search Results</span>
        <span class="text-gray-400 font-semibold">{{ $totalArticles }} founds</span>
    </div>

    <!-- cards -->
    <x-ui.news-card :articles="$articles" />
</x-ui.layout>
