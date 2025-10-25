<x-ui.layout title="My Menu - MyNewsApp">
    <!-- header -->
    <header class="flex items-center justify-between px-4 pt-4 pb-3">
        <div class="flex items-center gap-3">
            <button aria-label="Menu"
                class="bg-[#151924] rounded-full w-8 h-8 flex justify-center items-center text-white font-bold text-xl select-none leading-none">
                <span class="text-white">6</span>
            </button>
            <h1 class="font-semibold text-xl text-[#151924] select-none">
                News<span class="text-[#151924]">Feed</span>
            </h1>
        </div>
        <div class="flex gap-3">
            <!-- download bell with blue background -->
            <a href="" aria-label="Notifications"
                class="bg-white w-10 h-10 rounded-lg flex justify-center items-center transition-colors text-[#151924]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path fill-rule="evenodd"
                        d="M2 4.75C2 3.784 2.784 3 3.75 3h4.836c.464 0 .909.184 1.237.513l1.414 1.414a.25.25 0 0 0 .177.073h4.836c.966 0 1.75.784 1.75 1.75v8.5A1.75 1.75 0 0 1 16.25 17H3.75A1.75 1.75 0 0 1 2 15.25V4.75Zm8.75 4a.75.75 0 0 0-1.5 0v2.546l-.943-1.048a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.114 0l2.25-2.5a.75.75 0 1 0-1.114-1.004l-.943 1.048V8.75Z"
                        clip-rule="evenodd" />
                </svg>
            </a>
            <button aria-label="Options"
                class="bg-white w-10 h-10 rounded-lg flex justify-center items-center transition-colors text-[#151924]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <circle cx="10" cy="4" r="2" />
                    <circle cx="10" cy="10" r="2" />
                    <circle cx="10" cy="16" r="2" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Search Section -->
    <x-ui.search-bar />

    <!-- category tabs -->
    <x-ui.category-filter :categories="$categories" />

    <section class="px-4 mt-4 mb-24">
        @if (session('success'))
            <div class="fixed inset-0 flex items-center justify-center z-50">
                <div
                    class="bg-white rounded-xl shadow-lg w-full max-w-xs p-6 text-center relative font-sans animate-fade-in">
                    <div
                        class="mx-auto mb-6 w-24 h-24 rounded-full bg-gradient-to-r from-[#151924] to-[#151924] flex items-center justify-center relative">
                        <div class="bg-white w-12 h-12 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-[#151924]" fill="none" stroke="currentColor" stroke-width="3"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6L9 17l-5-5"></path>
                            </svg>
                        </div>
                        <!-- Decorative small circles -->
                        <span class="absolute -top-2 -left-2 w-3 h-3 bg-[#151924] rounded-full animate-pulse"></span>
                        <span
                            class="absolute top-2 right-1 w-2 h-2 bg-[#151924] rounded-full animate-pulse delay-150"></span>
                        <span
                            class="absolute bottom-1 left-10 w-2 h-2 bg-[#151924] rounded-full animate-pulse delay-300"></span>
                        <span
                            class="absolute bottom-5 right-5 w-3 h-3 bg-[#151924] rounded-full animate-pulse delay-450"></span>
                    </div>

                    <h2 class="text-[#151924] text-lg font-semibold mb-6 leading-snug">
                        🎉 {{ session('success') }}
                    </h2>

                    <div class="flex flex-col gap-2">
                        <a href="{{ route('page.my-menu') }}"
                            class="w-full py-3 bg-gradient-to-r from-[#151924] to-[#151924] rounded-lg text-white font-medium shadow-md hover:from-[#1e2230] hover:to-[#1e2230] transition text-center">
                            See Article
                        </a>
                        <a href="{{ route('page.my-menu') }}"
                            class="w-full py-3 border-2 border-[#151924] rounded-lg text-[#151924] font-medium hover:bg-[#151924] hover:text-white transition text-center">
                            Go to Home
                        </a>
                    </div>
                </div>
            </div>
        @endif

        @forelse ($articles as $article)
            <article
                class="flex gap-4 border border-gray-200 rounded-xl shadow-sm p-3 select-none cursor-pointer hover:shadow-md transition-shadow bg-white mb-3"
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
                        <div class="ml-auto flex items-center">
                            <!-- Bookmark Button -->
                            <button aria-label="Bookmark article"
                                class="p-1 rounded-md hover:bg-gray-100 transition-colors" title="Bookmark">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none"
                                    class="size-5 stroke-[#151924]" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path fill-rule="evenodd"
                                        d="M10 2c-1.716 0-3.408.106-5.07.31C3.806 2.45 3 3.414 3 4.517V17.25a.75.75 0 0 0 1.075.676L10 15.082l5.925 2.844A.75.75 0 0 0 17 17.25V4.517c0-1.103-.806-2.068-1.93-2.207A41.403 41.403 0 0 0 10 2Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <!-- Pencil Button -->
                            <a href="{{ route('frontend.my-menu.edit', $article->slug) }}" aria-label="Edit article"
                                class="p-1 rounded-md hover:bg-gray-100 transition-colors" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="[#151924]"
                                    class="size-5">
                                    <path
                                        d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                    <path
                                        d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                </svg>
                            </a>
                        </div>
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


    <!-- Floating Add Button -->
    <a href="{{ route('page.create-news') }}" aria-label="Add new article"
        class="fixed bottom-20 right-6 bg-[#151924] border-2 border-[#151924] hover:bg-transparent transition text-white hover:text-[#151924] rounded-full w-14 h-14 shadow-lg flex justify-center items-center max-w-md mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
    </a>

    {{-- <!-- Bottom Navigation --}}
    <x-ui.bottom-navigation />

    @push('scripts')
        <script>
            // Auto-close after 3s
            setTimeout(() => {
                document.querySelector('[data-alert-success]')?.remove();
            }, 3000);
        </script>
    @endpush
</x-ui.layout>
