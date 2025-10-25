<section class="py-3">
    <div class="px-4 flex items-center space-x-2">
        <!-- Search Box -->
        <div class="flex-1 relative">
            <span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                search
            </span>
            <input type="text" placeholder="Find Breaking News"
                class="w-full bg-[#53565d] text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-500"
                wire:model.live="search" />
        </div>

        <!-- Filter Button -->
        <button class="bg-[#53565d] p-3 rounded-xl flex items-center justify-center active:scale-95 transition">
            <span class="material-icons text-white">tune</span>
        </button>
    </div>


    <!-- Trending Section and Category Filter -->
    @include('components.ui.breaking-news-section', ['trending' => $trending])
    @include('components.ui.category-filter', ['categories' => $categories])

    <!-- Hasil pencarian -->
    <div class="space-y-2">
        @include('components.ui.news-card', ['articles' => $articles])
    </div>
</section>
