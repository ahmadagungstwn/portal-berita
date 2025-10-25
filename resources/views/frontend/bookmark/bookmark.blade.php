<x-ui.layout title="Bookmark - MyNewsApp">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.home') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">My Bookmark</h1>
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

    <!-- category tabs -->
    <x-ui.category-filter :categories="$categories" />

    <section class="px-4 mt-4 mb-24">
        @forelse ($articles as $article)
            <article
                class="bookmark-card flex gap-4 border border-gray-200 rounded-xl shadow-sm p-3 select-none hover:shadow-md transition-shadow bg-white mb-3"
                data-id="{{ $article->id }}" data-title="{{ $article->title }}"
                data-category="{{ $article->category->name }}"
                data-image="{{ $article->image_url ?? 'https://placehold.co/150x150' }}"
                data-likes="{{ $article->likes_count }}K" data-comments="{{ $article->comments_count }}K"
                data-source="{{ $article->author->first_name ?? 'Unknown' }}"
                data-source-logo="https://placehold.co/20x20/red/white?text={{ substr($article->author->first_name, 0, 1) ?? 'U' }}">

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
            <div class="flex flex-col items-center space-y-6 mt-16">
                <div
                    class="relative flex items-center justify-center w-32 h-32 rounded-full bg-gradient-to-b from-[#151924] to-gray-600 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-16 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
                <p class="text-[#151924] text-center text-base font-medium">
                    You have no bookmarked news
                </p>
                <a href="{{ route('page.search') }}"
                    class="bg-[#151924] text-white font-semibold text-base rounded-xl px-16 py-3 shadow-md hover:bg-white hover:text-[#151924] transition">
                    Explore News
                </a>
            </div>
        @endforelse
    </section>

    {{-- Remove Bookmark Modal --}}
    <x-ui.remove-modal-bookmark />

    {{-- Bottom Navigation --}}
    <x-ui.bottom-navigation />

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const modal = document.getElementById("modal");
                const modalOverlay = document.getElementById("modal-overlay");
                const cancelBtn = document.getElementById("cancel-btn");
                const removeBtn = document.getElementById("remove-btn");
                const modalTitle = document.getElementById("modal-title");
                const modalSourceName = document.getElementById("modal-source-name");
                const modalCategory = document.getElementById("modal-category");
                const modalLikes = document.getElementById("modal-likes");
                const modalComments = document.getElementById("modal-comments");

                let selectedCard = null;

                function openModal(card) {
                    selectedCard = card;

                    // isi modal dari data-* card
                    modalTitle.textContent = card.dataset.title;
                    modalSourceName.textContent = card.dataset.source;
                    modalCategory.textContent = card.dataset.category;
                    modalLikes.textContent = card.dataset.likes;
                    modalComments.textContent = card.dataset.comments;

                    // simpan ID artikel di modal
                    modal.dataset.articleId = card.dataset.id;

                    // tampilkan modal
                    modal.classList.remove("translate-y-full");
                    modal.classList.add("translate-y-0");
                    modalOverlay.classList.remove("opacity-0", "pointer-events-none");
                    modalOverlay.classList.add("opacity-50", "pointer-events-auto");
                }

                function closeModal() {
                    modal.classList.remove("translate-y-0");
                    modal.classList.add("translate-y-full");
                    modalOverlay.classList.remove("opacity-50", "pointer-events-auto");
                    modalOverlay.classList.add("opacity-0", "pointer-events-none");

                    // reset
                    selectedCard = null;
                    delete modal.dataset.articleId;
                }

                // klik bookmark button → buka modal
                document.querySelectorAll(".bookmark-btn").forEach(btn => {
                    btn.addEventListener("click", (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        openModal(btn.closest(".bookmark-card"));
                    });
                });

                cancelBtn.addEventListener("click", closeModal);
                modalOverlay.addEventListener("click", closeModal);

                // hapus bookmark
                removeBtn.addEventListener("click", () => {
                    const articleId = modal.dataset.articleId;
                    if (!articleId || !selectedCard) return;

                    fetch(`/bookmark/${articleId}`, {
                            method: "DELETE",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json"
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === "removed") {
                                // hapus card dari DOM
                                selectedCard.remove();
                                closeModal();
                            }
                        })
                        .catch(err => console.error(err));
                });
            });
        </script>
    @endpush
</x-ui.layout>
