<nav aria-label="Primary"
    class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-7 py-3 flex justify-between max-w-screen-md mx-auto rounded-t-2xl shadow-lg">

    {{-- Home --}}
    <a href="{{ route('page.home') }}"
        class="flex flex-col items-center justify-center gap-1 transition
        {{ request()->routeIs('page.home') ? 'text-[#151924]' : 'text-gray-400 hover:text-[#151924]' }}
         ">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            class="size-6  {{ request()->routeIs('page.home') ? 'fill-black stroke-black' : 'fill-none stroke-current' }}">
            <path
                d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
            <path
                d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
        </svg>

        <span class="text-xs font-semibold">Home</span>
    </a>

    {{-- Search --}}
    <a href="{{ route('page.search') }}"
        class="flex flex-col items-center justify-center gap-1 transition
        {{ request()->routeIs('page.search') ? 'text-[#151924]' : 'text-gray-400 hover:text-[#151924]' }}">
        <svg class="w-6 h-6 {{ request()->routeIs('page.search') ? 'fill-black stroke-black' : 'fill-none stroke-current' }}"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <span class="text-xs">Search</span>
    </a>

    {{-- Bookmark --}}
    <a href="{{ route('page.my-bookmark') }}"
        class="flex flex-col items-center justify-center gap-1 transition
        {{ request()->routeIs('page.my-bookmark') ? 'text-[#151924]' : 'text-gray-400 hover:text-[#151924]' }}">
        <svg class="w-6 h-6 {{ request()->routeIs('page.my-bookmark') ? 'fill-black stroke-black' : 'fill-none stroke-current' }}"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path fill-rule="evenodd"
                d="M10 2c-1.716 0-3.408.106-5.07.31C3.806 2.45 3 3.414 3 4.517V17.25a.75.75 0 0 0 1.075.676L10 15.082l5.925 2.844A.75.75 0 0 0 17 17.25V4.517c0-1.103-.806-2.068-1.93-2.207A41.403 41.403 0 0 0 10 2Z"
                clip-rule="evenodd" />
        </svg>
        <span class="text-xs">Bookmark</span>
    </a>

    {{-- Menu --}}
    <a href="{{ route('page.my-menu') }}"
        class="flex flex-col items-center justify-center gap-1 transition
        {{ request()->routeIs('page.my-menu') ? 'text-[#151924]' : 'text-gray-400 hover:text-[#151924]' }}">
        <svg class="w-6 h-6 {{ request()->routeIs('page.my-menu') ? 'fill-black stroke-black' : 'fill-none stroke-current' }}"
            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="4" y1="6" x2="20" y2="6"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="18" x2="20" y2="18"></line>
        </svg>
        <span class="text-xs">Menu</span>
    </a>

    {{-- Profile --}}
    <a href="{{ route('page.my-profile') }}"
        class="flex flex-col items-center justify-center gap-1 transition
        {{ request()->routeIs('page.my-profile') ? 'text-[#151924]' : 'text-gray-400 hover:text-[#151924]' }}">
        <svg class="w-6 h-6 {{ request()->routeIs('page.my-profile') ? 'fill-black stroke-black' : 'fill-none stroke-current' }}"
            fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="12" cy="7" r="4"></circle>
            <path d="M5.5 21a6.5 6.5 0 0113 0"></path>
        </svg>
        <span class="text-xs">Profile</span>
    </a>
</nav>
