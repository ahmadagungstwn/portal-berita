<x-ui.layout title="Home - MyNewsApp">
    <!-- Top Bar with logo and notifications -->
    <header class="flex items-center justify-between px-4 pt-4 pb-3">
        <div class="flex items-center gap-3">
            <button aria-label="Menu"
                class="bg-[#151924] border border-gray-900 rounded-full w-8 h-8 flex justify-center items-center font-bold text-xl select-none leading-none">
                <span class="text-white">B</span>
            </button>
            <h1 class="font-semibold text-xl text-[#151924] select-none">
                News<span class="text-gray-900">Feed</span>
            </h1>
        </div>
        <div class="flex flex-col gap-3">
            <!-- Notification bell with blue background -->
            <a href="notification-list.html" aria-label="Notifications"
                class="bg-white w-8 h-8 rounded-full flex justify-center items-center hover:bg-gray-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                    class="size-5 text-[#151924]">
                    <path fill-rule="evenodd"
                        d="M12 2.25A6.75 6.75 0 0 0 5.25 9v.75a8.217 8.217 0 0 1-2.119 5.52.75.75 0 0 0 .298 1.206c1.544.57 3.16.99 4.831 1.243a3.75 3.75 0 1 0 7.48 0 24.583 24.583 0 0 0 4.83-1.244.75.75 0 0 0 .298-1.205 8.217 8.217 0 0 1-2.118-5.52V9A6.75 6.75 0 0 0 12 2.25ZM9.75 18c0-.034 0-.067.002-.1a25.05 25.05 0 0 0 4.496 0l.002.1a2.25 2.25 0 1 1-4.5 0Z"
                        clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </header>

    {{-- Greeting Section --}}
    <x-ui.greeting-section />

    {{-- Search Section --}}
    <section class="py-3">
        <div class="flex items-center space-x-2 px-4">
            <!-- Search Box -->
            <div class="flex-1 relative ">
                <span class="material-icons absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                    search
                </span>
                <input id="search-input" type="text" placeholder="Find Breaking News"
                    class="w-full bg-[#151924] text-white pl-10 pr-4 py-3 rounded-xl border border-[#202735] focus:outline-none focus:ring-2 focus:ring-gray-500" />
            </div>
            <!-- Filter Button -->
            <button class="bg-[#151924] p-3 rounded-xl flex items-center justify-center active:scale-95 transition">
                <span class="material-icons text-white">tune</span>
            </button>
        </div>

        <!-- Trending Section and Category Filter -->
        @include('components.ui.tranding-news-section', ['trending' => $trending])

        <div>
            <div class="flex items-center justify-between mb-2 px-4">
                <h3 class="font-semibold text-base">News</h3>
                <a href="{{ route('page.see-all') }}" class="text-gray-600 text-sm font-semibold hover:underline"
                    aria-label="See all related articles">See all</a>
            </div>
            @include('components.ui.category-filter', ['categories' => $categories])
        </div>
        <!-- Hasil pencarian -->
        <div id="articles-container" class="space-y-2 mb-24">
            @include('components.ui.news-card', ['articles' => $articles])
            <div />
    </section>

    {{-- <!-- Bottom Navigation --}}
    <x-ui.bottom-navigation />

    @push('scripts')
        <script>
            // fungsi category filter
            document.addEventListener("DOMContentLoaded", () => {
                const buttons = document.querySelectorAll(".category-btn");
                const container = document.getElementById("articles-container");

                buttons.forEach(btn => {
                    btn.addEventListener("click", () => {
                        const categoryId = btn.dataset.category;
                        container.innerHTML = "<p class='text-gray-400'>Loading...</p>";

                        fetch(`/articles/category/${categoryId}`)
                            .then(res => res.text())
                            .then(html => container.innerHTML = html)
                            .catch(() => container.innerHTML =
                                "<p class='text-red-500'>Gagal memuat artikel.</p>"
                            );

                        // reset semua button ke default
                        buttons.forEach(b => {
                            b.classList.remove("bg-[#151924]", "text-white");
                            b.classList.add("bg-[#ece0e0]", "text-[#151924]",
                                "hover:bg-[#151924]", "hover:text-white");
                        });

                        // kasih style aktif ke button yang dipilih
                        btn.classList.remove("bg-[#ece0e0]", "text-[#151924]", "hover:bg-[#151924]",
                            "hover:text-white");
                        btn.classList.add("bg-[#151924]", "text-white");
                    });
                });
            });

            // fungsi search
            const searchInput = document.getElementById('search-input');

            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const query = searchInput.value.trim();
                    const container = document.getElementById('articles-container');

                    // **Jika search kosong, tampilkan trending & category kembali**
                    if (!query) {
                        document.querySelector('.breaking-news-section')?.classList.remove('hidden');
                        document.querySelector('.category-filter')?.classList.remove('hidden');
                        return; // hentikan eksekusi fetch
                    }

                    // hide trending & category
                    document.querySelector('.breaking-news-section')?.classList.add('hidden');
                    document.querySelector('.category-filter')?.classList.add('hidden');

                    container.innerHTML = "<p class='text-gray-400'>Searching...</p>";

                    fetch(`/search?query=${encodeURIComponent(query)}`)
                        .then(res => res.text())
                        .then(html => container.innerHTML = html)
                        .catch(() => container.innerHTML =
                            "<p class='text-red-500'>Gagal memuat artikel.</p>"
                        );
                }
            });

            // Bookmark Button
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.bookmark-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        let articleId = this.dataset.articleId;
                        let svgIcon = this.querySelector('svg');

                        fetch(`/bookmark/${articleId}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                },
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.status === 'added') {
                                    svgIcon.classList.add('fill-[#151924]');
                                    svgIcon.classList.remove('fill-none');
                                } else if (data.status === 'removed') {
                                    svgIcon.classList.remove('fill-[#151924]');
                                    svgIcon.classList.add('fill-none');
                                }
                            })
                            .catch(err => console.error('Error:', err));
                    });
                });
            });
        </script>
    @endpush
</x-ui.layout>
