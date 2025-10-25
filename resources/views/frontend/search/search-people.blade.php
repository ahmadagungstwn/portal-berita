<x-ui.layout title="People - MyNewsApp">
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
        <span class="text-gray-400 font-semibold">{{ $totalUsers }} founds</span>
    </div>

    <!-- List -->
    <div class="px-4 py-3 space-y-3">
        @foreach ($users as $user)
            <article class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-4 min-w-0">
                    <div class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1e928b6c-e4d0-47a7-8b1d-5dcb65570591.png"
                            alt="BBC News blue circular logo with white text BBC" class="h-full w-full object-cover"
                            onerror="this.style.backgroundColor='#e53e3e';this.src='';" />
                    </div>
                    <div class="truncate">
                        <h2 class="font-semibold text-gray-900 truncate">{{ $user->name }}</h2>
                        <p class="text-xs text-gray-400 truncate">6.5M Followers</p>
                    </div>
                </div>
                <button aria-label="Following BBC News"
                    class="rounded-lg border border-[#151924] text-[#151924] px-4 py-1 text-xs font-medium whitespace-nowrap hover:bg-gray-50 focus:outline-none">
                    Following
                </button>
            </article>
            <article class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-4 min-w-0">
                    <div class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d511ef6a-fae9-416f-a415-191c612f73f8.png"
                            alt="CNET circular logo in blue background with white text CNET"
                            class="h-full w-full object-cover"
                            onerror="this.style.backgroundColor='#cc0000';this.src='';" />
                    </div>
                    <div class="truncate">
                        <h2 class="font-semibold text-gray-900 truncate">CNET</h2>
                        <p class="text-xs text-gray-400 truncate">148K Followers</p>
                    </div>
                </div>
                <button aria-label="Follow CNET"
                    class="rounded-lg bg-[#151924] text-white px-4 py-1 text-xs font-medium whitespace-nowrap hover:bg-gray-500 focus:outline-none">
                    + Follow
                </button>
            </article>

            <article class="bg-white rounded-xl border border-gray-200 p-4 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-4 min-w-0">
                    <div class="flex-shrink-0 h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c0877a29-72c3-4a55-86c4-31314d8cb1bd.png"
                            alt="Daily Mail circular logo with blue background and white letter M"
                            class="h-full w-full object-cover"
                            onerror="this.style.backgroundColor='#00439a';this.src='';" />
                    </div>
                    <div class="truncate">
                        <h2 class="font-semibold text-gray-900 truncate">Daily Mail</h2>
                        <p class="text-xs text-gray-400 truncate">577.4K Followers</p>
                    </div>
                </div>
                <button aria-label="Follow Daily Mail"
                    class="rounded-lg bg-[#151924] text-white px-4 py-1 text-xs font-medium whitespace-nowrap hover:bg-gray-500 focus:outline-none">
                    + Follow
                </button>
            </article>
        @endforeach
    </div>
</x-ui.layout>
