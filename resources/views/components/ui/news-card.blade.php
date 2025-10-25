<section class="px-4 mt-4">
    <!-- card 1 -->
    @forelse ($articles as $article)
        <article
            class="flex gap-4 border border-gray-200 rounded-xl shadow-sm p-3 select-none hover:shadow-md transition-shadow bg-white mb-3"
            role="article" aria-label="Wow! USA Develops New Way of Faster and More ...">
            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2ea0f9b6-d254-4bf4-8346-cf9dc3d6f1ff.png"
                alt="{{ $article->title }}" class="w-28 h-28 rounded-lg object-cover flex-shrink-0"
                onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d30b3fcc-17a5-4d62-b763-b0d39bf7785b.png';" />
            <div class="flex flex-col justify-between flex-grow">
                <a href="{{ route('article.detail', $article->slug) }}">
                    <h3 class="font-semibold text-sm text-gray-900 leading-snug mb-2 line-clamp-3">
                        {{ Str::limit($article->title, 45) }}
                    </h3>
                </a>
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-2 select-none">
                    <img alt="Author avatar" class="w-6 h-6 rounded-full"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzJ0tcfcbdeLi7AwDtZLm--ohhfspUXvxY8zmiF1L2hq_dGoys9dsiS5JJJkomVAOz5gwI2qykQ2ayVRcWTP2bBi1D9jYXr7x8yolvwmwcJkfNIYonSxRsPyiwG8M3IxmM1Zo3wa2J2_vIDDuPUyYFS3962cH1wkuh_ow9sawG3Yzp0fjS7aAXqZHMjw6-rIBdjctsVkxHyHxFLkGKb7WaJBMaGxIGhXGJ2a3rzagjfmTEzzbrOxpgdS7dZ5U9IVbePmtCbRCTfH4G" />
                    <span class="font-semibold">{{ $article->author->first_name }}</span>
                    <span
                        class="bg-[#151924] text-white rounded px-2 py-0.5 select-text">{{ $article->category->name }}</span>
                </div>
                <div class="flex items-center gap-3 text-gray-400 text-[12px]">
                    <div class="inline-flex items-center gap-1 select-none" aria-label="Likes 316 Thousand">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current text-[#151924]"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.343 3.172 11.515a4 4 0 010-5.656z" />
                        </svg>
                        <span>{{ $article->likes_count }}K</span>
                    </div>
                    <div class="inline-flex items-center gap-1 select-none" aria-label="Comments 110.5 Thousand">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-current text-gray-400"
                            fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-6l-5 5v-5H7a2 2 0 01-2-2v-2" />
                        </svg>
                        <span>{{ $article->comments_count }}K</span>
                    </div>
                    <button aria-label="Bookmark article" data-article-id="{{ $article->id }}"
                        class="bookmark-btn ml-auto p-1 rounded-md hover:bg-gray-100 transition-colors cursor-pointer"
                        title="Bookmark">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            class="size-5 stroke-[#151924] {{ auth()->user() && auth()->user()->bookmarks->contains($article->id) ? 'fill-[#151924]' : 'fill-none' }}"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path fill-rule="evenodd"
                                d="M10 2c-1.716 0-3.408.106-5.07.31C3.806 2.45 3 3.414 3 4.517V17.25a.75.75 0 0 0 1.075.676L10 15.082l5.925 2.844A.75.75 0 0 0 17 17.25V4.517c0-1.103-.806-2.068-1.93-2.207A41.403 41.403 0 0 0 10 2Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </article>
    @empty
        <!-- Empty State Container -->
        <div class="text-center">
            <div class="bg-gray-200 rounded-full mt-12 inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-24">
                    <path fill-rule="evenodd"
                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-2.625 6c-.54 0-.828.419-.936.634a1.96 1.96 0 0 0-.189.866c0 .298.059.605.189.866.108.215.395.634.936.634.54 0 .828-.419.936-.634.13-.26.189-.568.189-.866 0-.298-.059-.605-.189-.866-.108-.215-.395-.634-.936-.634Zm4.314.634c.108-.215.395-.634.936-.634.54 0 .828.419.936.634.13.26.189.568.189.866 0 .298-.059.605-.189.866-.108.215-.395.634-.936.634-.54 0-.828-.419-.936-.634a1.96 1.96 0 0 1-.189-.866c0-.298.059-.605.189-.866Zm-4.34 7.964a.75.75 0 0 1-1.061-1.06 5.236 5.236 0 0 1 3.73-1.538 5.236 5.236 0 0 1 3.695 1.538.75.75 0 1 1-1.061 1.06 3.736 3.736 0 0 0-2.639-1.098 3.736 3.736 0 0 0-2.664 1.098Z"
                        clip-rule="evenodd" />
                </svg>

            </div>
            <h2 class="mt-4 text-2xl font-semibold text-[#151924]">No results found</h2>
            <p class="mt-2 text-gray-500">Please try another keyword</p>
        </div>
    @endforelse
</section>
