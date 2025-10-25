<!-- Tabs -->
<nav class="flex justify-around border-b border-gray-500 mb-3">
    <a href="{{ route('page.search') }}"
        class="py-3 {{ request()->routeIs('page.search') ? 'text-[#151924] border-b-2 border-[#151924] font-semibold' : 'text-gray-500 hover:text-[#151924]' }}">
        News
    </a>
    <a href="{{ route('page.search-people') }}"
        class="py-3 {{ request()->routeIs('page.search-people') ? 'text-[#151924] border-b-2 border-[#151924] font-semibold' : 'text-gray-500 hover:text-[#151924]' }}">
        People
    </a>
    <a href="{{ route('page.search-hashtag') }}"
        class="py-3 {{ request()->routeIs('page.search-hashtag') ? 'text-[#151924] border-b-2 border-[#151924] font-semibold' : 'text-gray-500 hover:text-[#151924]' }}">
        Hashtag
    </a>
</nav>
