<x-ui.layout :title="'Hashtag - ' . $tag->name">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.search-hashtag') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Hashtag</h1>
        <div class="w-10"></div>
    </header>

    <!-- Hashtag label and count -->
    <div class="mt-3 text-center">
        <span
            class="inline-block bg-[#151924] text-white rounded-full px-5 py-2 font-semibold text-sm select-none">#{{ $tag->name }}</span>
        <p class="mt-2 text-[#151924] font-semibold text-base">{{ $totalArticles }} News</p>
    </div>

    <!-- Tabs -->
    <nav class="flex justify-around border-b border-gray-500 mb-3">
        <button id="tab-top" class="tab-btn py-3 text-[#151924] border-b-2 border-[#151924] font-semibold"
            onclick="switchTab('top')">Top</button>
        <button id="tab-recent" class="tab-btn py-3 text-gray-500 hover:text-[#151924] transition-colors"
            onclick="switchTab('recent')">Recent</button>
    </nav>

    <!-- Top Articles -->
    <section id="content-top" class="px-4 mb-24">
        @forelse($topLikedArticles as $article)
            <article
                class="flex gap-4 border border-gray-200 rounded-xl shadow-sm p-3 select-none cursor-pointer hover:shadow-md transition-shadow bg-white mb-3">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2ea0f9b6-d254-4bf4-8346-cf9dc3d6f1ff.png"
                    alt="{{ $article->title }}" class="w-28 h-28 rounded-lg object-cover flex-shrink-0"
                    onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d30b3fcc-17a5-4d62-b763-b0d39bf7785b.png';" />
                <div class="flex flex-col justify-between flex-grow">
                    <h3 class="font-semibold text-sm text-gray-900 leading-snug mb-2 line-clamp-3">
                        {{ $article->title }}
                    </h3>
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <img alt="Author avatar" class="w-6 h-6 rounded-full"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzJ0tcfcbdeLi7AwDtZLm--ohhfspUXvxY8zmiF1L2hq_dGoys9dsiS5JJJkomVAOz5gwI2qykQ2ayVRcWTP2bBi1D9jYXr7x8yolvwmwcJkfNIYonSxRsPyiwG8M3IxmM1Zo3wa2J2_vIDDuPUyYFS3962cH1wkuh_ow9sawG3Yzp0fjS7aAXqZHMjw6-rIBdjctsVkxHyHxFLkGKb7WaJBMaGxIGhXGJ2a3rzagjfmTEzzbrOxpgdS7dZ5U9IVbePmtCbRCTfH4G" />
                        <span class="font-semibold">{{ $article->author->name }}</span>
                        <span class="bg-[#151924] text-white rounded px-2 py-0.5">{{ $article->category->name }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-gray-400 text-[12px]">
                        <div class="inline-flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current text-[#151924]"
                                viewBox="0 0 20 20">
                                <path
                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.343 3.172 11.515a4 4 0 010-5.656z" />
                            </svg>
                            <span>{{ $article->likes_count }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-current text-gray-400"
                                fill="none" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-6l-5 5v-5H7a2 2 0 01-2-2v-2" />
                            </svg>
                            <span>{{ $article->comments_count }}</span>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-gray-500 text-center">No articles found.</p>
        @endforelse
    </section>

    <!-- Recent Articles -->
    <section id="content-recent" class="hidden px-4 mb-24">
        @forelse($latestArticles as $article)
            <!-- Reuse the same card component -->
            <article
                class="flex gap-4 border border-gray-200 rounded-xl shadow-sm p-3 select-none cursor-pointer hover:shadow-md transition-shadow bg-white mb-3">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2ea0f9b6-d254-4bf4-8346-cf9dc3d6f1ff.png"
                    alt="{{ $article->title }}" class="w-28 h-28 rounded-lg object-cover flex-shrink-0"
                    onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d30b3fcc-17a5-4d62-b763-b0d39bf7785b.png';" />
                <div class="flex flex-col justify-between flex-grow">
                    <h3 class="font-semibold text-sm text-gray-900 leading-snug mb-2 line-clamp-3">
                        {{ $article->title }}
                    </h3>
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <img alt="Author avatar" class="w-6 h-6 rounded-full"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzJ0tcfcbdeLi7AwDtZLm--ohhfspUXvxY8zmiF1L2hq_dGoys9dsiS5JJJkomVAOz5gwI2qykQ2ayVRcWTP2bBi1D9jYXr7x8yolvwmwcJkfNIYonSxRsPyiwG8M3IxmM1Zo3wa2J2_vIDDuPUyYFS3962cH1wkuh_ow9sawG3Yzp0fjS7aAXqZHMjw6-rIBdjctsVkxHyHxFLkGKb7WaJBMaGxIGhXGJ2a3rzagjfmTEzzbrOxpgdS7dZ5U9IVbePmtCbRCTfH4G" />
                        <span class="font-semibold">{{ $article->author->name }}</span>
                        <span class="bg-[#151924] text-white rounded px-2 py-0.5">{{ $article->category->name }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-gray-400 text-[12px]">
                        <div class="inline-flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current text-[#151924]"
                                viewBox="0 0 20 20">
                                <path
                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.343 3.172 11.515a4 4 0 010-5.656z" />
                            </svg>
                            <span>{{ $article->likes_count }}</span>
                        </div>
                        <div class="inline-flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-current text-gray-400"
                                fill="none" viewBox="0 0 24 24" stroke-width="2">
                                <path d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-6l-5 5v-5H7a2 2 0 01-2-2v-2" />
                            </svg>
                            <span>{{ $article->comments_count }}</span>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-gray-500 text-center">No articles found.</p>
        @endforelse
    </section>

    @push('scripts')
        <script>
            // Switch tab
            function switchTab(tab) {
                document.getElementById('content-top').classList.add('hidden');
                document.getElementById('content-recent').classList.add('hidden');
                document.getElementById('tab-top').classList.remove('text-[#151924]', 'border-b-2', 'border-[#151924]');
                document.getElementById('tab-recent').classList.remove('text-[#151924]', 'border-b-2', 'border-[#151924]');

                if (tab === 'top') {
                    document.getElementById('content-top').classList.remove('hidden');
                    document.getElementById('tab-top').classList.add('text-[#151924]', 'border-b-2', 'border-[#151924]');
                } else {
                    document.getElementById('content-recent').classList.remove('hidden');
                    document.getElementById('tab-recent').classList.add('text-[#151924]', 'border-b-2', 'border-[#151924]');
                }
            }
        </script>
    @endpush
</x-ui.layout>
