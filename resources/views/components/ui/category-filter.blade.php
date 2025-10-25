<section class="category-filter mb-4 px-4">
    <nav class="flex space-x-3 overflow-x-auto no-scrollbar" aria-label="News categories">
        @foreach ($categories as $category)
            <button data-category="{{ $category->id }}"
                class="category-btn flex-shrink-0 px-4 py-1.5 text-[13px] font-medium rounded-lg select-none transition-colors
                bg-[#ece0e0] text-[#151924] hover:bg-[#151924] hover:text-white">
                {{ $category->name }}
            </button>
        @endforeach
    </nav>
</section>
