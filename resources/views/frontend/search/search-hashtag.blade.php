<x-ui.layout title="Hashtag - MyNewsApp">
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

    <!-- Search Results count -->
    <div class="flex justify-between items-center px-4 py-3 text-xs text-gray-500">
        <span>Search Results</span>
        <span class="text-gray-400 font-semibold">{{ $totalHashtags }} founds</span>
    </div>

    <!-- List of Hashtags -->
    <main class="flex-1 overflow-y-auto px-4 pb-10 space-y-3">
        @foreach ($hashtags as $hashtag)
            <a href="{{ route('page.detail-hashtag', $hashtag->name) }}" tabindex="0"
                class="flex justify-between items-center bg-white rounded-lg border border-gray-200 py-3 px-5 cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-300 hover:bg-gray-50 transition mt-1"
                role="listitem">
                <p class="font-semibold text-gray-800 truncate">#{{ $hashtag->name }}</p>
                <div class="flex items-baseline space-x-2 whitespace-nowrap">
                    <span class="text-xs font-semibold text-[#151924]">{{ $hashtag->articles_count }}K</span>
                    <span class="text-xs font-light text-gray-500">News</span>
                </div>
            </a>
        @endforeach
    </main>
</x-ui.layout>
