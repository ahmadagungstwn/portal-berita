<x-ui.layout title="Detail Article - MyNewsApp">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.home') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <div class="flex gap-3">
            <button id="shareBtn" aria-label="Share" title="Share"
                class="bg-[#151924] w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-white hover:text-[#151924]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="18" cy="5" r="3" />
                    <circle cx="6" cy="12" r="3" />
                    <circle cx="18" cy="19" r="3" />
                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
                </svg>
            </button>
            <button aria-label="Bookmark" title="Bookmark"
                class="bg-[#151924] w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-white hover:text-[#151924]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                </svg>
            </button>
            <button aria-label="Options"
                class="bg-white w-10 h-10 rounded-xl flex justify-center items-center transition-colors text-[#151924]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                    <circle cx="10" cy="4" r="2" />
                    <circle cx="10" cy="10" r="2" />
                    <circle cx="10" cy="16" r="2" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Main article content -->
    <article class="px-4 pt-4 pb-12 space-y-5">
        <div class="rounded-lg overflow-hidden shadow-sm">
            <img src="{{ $article->image ? Storage::url($article->image) : asset('img/default.png') }}"
                alt="Article Image"
                alt="Joe Biden at a press conference, speaking in front of microphones with a blur[#151924] dark background with warm lights"
                class="w-full object-cover"
                onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/da5499b1-8b70-4250-b589-358714c0f740.png';" />
        </div>

        <h1 class="font-semibold text-lg leading-snug">
            {{ $article->title }}
        </h1>

        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-[#151924] font-semibold">
            <span class="py-0.5 px-2 border border-[#151924] rounded">{{ $article->category->name }}</span>
            <div class="flex items-center space-x-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                    <path fill-rule="evenodd"
                        d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"
                        clip-rule="evenodd" />
                </svg>
                <span>638.8K</span>
            </div>
            <div class="flex items-center space-x-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path
                        d="M1 8.25a1.25 1.25 0 1 1 2.5 0v7.5a1.25 1.25 0 1 1-2.5 0v-7.5ZM11 3V1.7c0-.268.14-.526.395-.607A2 2 0 0 1 14 3c0 .995-.182 1.948-.514 2.826-.204.54.166 1.174.744 1.174h2.52c1.243 0 2.261 1.01 2.146 2.247a23.864 23.864 0 0 1-1.341 5.974C17.153 16.323 16.072 17 14.9 17h-3.192a3 3 0 0 1-1.341-.317l-2.734-1.366A3 3 0 0 0 6.292 15H5V8h.963c.685 0 1.258-.483 1.612-1.068a4.011 4.011 0 0 1 2.166-1.73c.432-.143.853-.386 1.011-.814.16-.432.248-.9.248-1.388Z" />
                </svg>
                <span>{{ $article->likes_count }}K</span>
            </div>
            <div class="flex items-center space-x-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path fill-rule="evenodd"
                        d="M10 2c-2.236 0-4.43.18-6.57.524C1.993 2.755 1 4.014 1 5.426v5.148c0 1.413.993 2.67 2.43 2.902 1.168.188 2.352.327 3.55.414.28.02.521.18.642.413l1.713 3.293a.75.75 0 0 0 1.33 0l1.713-3.293a.783.783 0 0 1 .642-.413 41.102 41.102 0 0 0 3.55-.414c1.437-.231 2.43-1.49 2.43-2.902V5.426c0-1.413-.993-2.67-2.43-2.902A41.289 41.289 0 0 0 10 2ZM6.75 6a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Zm0 2.5a.75.75 0 0 0 0 1.5h3.5a.75.75 0 0 0 0-1.5h-3.5Z"
                        clip-rule="evenodd" />
                </svg>
                <span>{{ $article->comments_count }}K</span>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-4">
            <img class="rounded-full h-10 w-10 object-cover border border-[#151924]"
                src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1ba120b5-ef19-4f11-926c-31ee8024606e.png"
                alt="BBC News circular [#151924] logo with white text"
                onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/0b28706c-a258-4aa8-9451-e2230f2fa70d.png';" />
            <div class="text-sm">
                <p class="font-semibold text-[#151924]">{{ $article->author->name }}</p>
                <p class="text-gray-500 text-xs">
                    {{ $article->created_at->locale('id_ID')->isoFormat('d F Y \p\\u\\k\\u\\l H:i') }}
                </p>
            </div>
            <button
                class="ml-auto bg-[#151924] text-white rounded-lg px-4 py-1 hover:bg-white hover:text-[#151924] hover:border hover:border-[#151924] transition text-sm font-semibold">
                + Follow
            </button>
        </div>

        <div class="text-gray-700 text-sm leading-relaxed mt-4 w-full max-w-[1122px] mx-auto">
            {!! $article->body !!}
        </div>


        <p class="text-gray-700 text-sm leading-relaxed mt-3">
            Vitae purus faucibus ornare suspendisse sed. Sed enim ut sem viverra
            aliquet eget sit amet tellus. Eget arcu dictum varius duis at
            consectetur. Sed risus pretium quam vulputate dignissim suspendisse in
            est ante. Phasellus egestas tellus rutrum tellus pellentesque.
        </p>
        <p class="text-gray-700 text-sm leading-relaxed mt-3">
            At lectus urna duis convallis convallis tellus id. Neque aliquam
            vestibulum morbi blandit cursus risus. Turpis nunc eget lorem dolor sed
            viverra ipsum.
        </p>

        <div class="rounded-lg overflow-hidden shadow-sm mt-6">
            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/53013021-ab40-4eb9-a7ff-018238073875.png"
                alt="Large conference meeting with many attendees in formal suits and a large table, white walls and overhead lights"
                class="w-full object-cover"
                onerror="this.onerror=null;this.src='https://placehold.co/720x400?text=Image+not+available';" />
        </div>

        <p class="text-gray-700 text-sm leading-relaxed mt-3">
            Lectus mauris ultrices eros in cursus turpis massa tincidunt dui.
            Rhoncus dolor purus non enim praesent elementum facilisis leo. Id leo in
            vitae turpis massa sed elementum tempus egestas. Egestas rutrum tellus
            pellentesque eu. Nunc lobortis mattis aliquam faucibus purus. Auctor
            neque vitae tempus quam. Diam maecenas ultricies mi eget mauris pharetra
            et ultrices neque.
        </p>
        <p class="text-gray-700 text-sm leading-relaxed mt-3 mb-4">
            Viverra nibh cras pulvinar mattis nunc sed blandit libero. Phasellus
            egestas tellus rutrum tellus pellentesque eu. Tellus cras adipiscing
            enim eu turpis. Nunc aliquet bibendum enim facilisis gravida neque
            convallis a cras. Nibh ipsum consequat nisl vel pretium lectus quam id
            leo.
        </p>

        <!-- Tags -->
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach ($article->tags as $tag)
                <span
                    class="text-xs text-[#151924] border border-[#151924] rounded py-1 px-3 hover:bg-gray-50 cursor-pointer">
                    #{{ $tag->name }}
                </span>
            @endforeach
        </div>


        <!-- Helpfulness -->
        <div class="flex items-center justify-between text-sm font-semibold mb-6">
            <span>Is this news helpful?</span>
            <div class="flex items-center gap-6">
                <button aria-label="Like" class="flex items-center gap-1 text-[#151924] hover:opacity-80"
                    title="Like">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path
                            d="M1 8.25a1.25 1.25 0 1 1 2.5 0v7.5a1.25 1.25 0 1 1-2.5 0v-7.5ZM11 3V1.7c0-.268.14-.526.395-.607A2 2 0 0 1 14 3c0 .995-.182 1.948-.514 2.826-.204.54.166 1.174.744 1.174h2.52c1.243 0 2.261 1.01 2.146 2.247a23.864 23.864 0 0 1-1.341 5.974C17.153 16.323 16.072 17 14.9 17h-3.192a3 3 0 0 1-1.341-.317l-2.734-1.366A3 3 0 0 0 6.292 15H5V8h.963c.685 0 1.258-.483 1.612-1.068a4.011 4.011 0 0 1 2.166-1.73c.432-.143.853-.386 1.011-.814.16-.432.248-.9.248-1.388Z" />
                    </svg>
                    <span>381.4K</span>
                </button>
                <button aria-label="Dislike" class="flex items-center gap-1 text-gray-400 hover:text-[#151924]"
                    title="Dislike">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path
                            d="M18.905 12.75a1.25 1.25 0 1 1-2.5 0v-7.5a1.25 1.25 0 0 1 2.5 0v7.5ZM8.905 17v1.3c0 .268-.14.526-.395.607A2 2 0 0 1 5.905 17c0-.995.182-1.948.514-2.826.204-.54-.166-1.174-.744-1.174h-2.52c-1.243 0-2.261-1.01-2.146-2.247.193-2.08.651-4.082 1.341-5.974C2.752 3.678 3.833 3 5.005 3h3.192a3 3 0 0 1 1.341.317l2.734 1.366A3 3 0 0 0 13.613 5h1.292v7h-.963c-.685 0-1.258.482-1.612 1.068a4.01 4.01 0 0 1-2.166 1.73c-.432.143-.853.386-1.011.814-.16.432-.248.9-.248 1.388Z" />
                    </svg>
                    <span>21.3K</span>
                </button>
            </div>
        </div>

        <!-- Comments -->
        <section class="border border-[#151924] rounded-lg px-4 py-3 mb-6">
            <div
                class="flex items-center justify-between border-b border-[#151924] pb-2 mb-2 text-[#151924] font-semibold text-sm">
                <h3>Comments</h3>
                <span>170.5K</span>
            </div>
            <div class="flex items-center gap-3">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/fc6569a6-70ca-437f-8a54-cb2574ea2d53.png"
                    alt="Avatar of a female user with short brown hair, friendly smile"
                    class="rounded-full object-cover h-10 w-10 border border-gray-200"
                    onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/d0de6430-fbd8-42e8-b908-a2f547a36f7b.png';" />
                <input id="commentTrigger" type="text" placeholder="Add a comment ..."
                    class="flex-grow outline-none text-sm text-gray-700 border border-gray-300 rounded-full px-4 py-2 focus:ring-2 focus:ring-[#151924] transition"
                    aria-label="Add a comment" />
            </div>
        </section>

        <!-- Related Articles -->
        <section>
            <div class="flex items-center justify-between mb-3 px-1">
                <h3 class="font-semibold text-base">Related</h3>
                <a href="#" class="text-[#151924] text-sm font-semibold hover:underline"
                    aria-label="See all related articles">See all</a>
            </div>

            <!-- Related article list items -->
            <div class="space-y-4">
                <!-- Item 1 -->
                @foreach ($latestArticles as $article)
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
                                <div class="inline-flex items-center gap-1 select-none"
                                    aria-label="Likes 316 Thousand">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 fill-current text-[#151924]" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path
                                            d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.343 3.172 11.515a4 4 0 010-5.656z" />
                                    </svg>
                                    <span>{{ $article->likes_count }}K</span>
                                </div>
                                <div class="inline-flex items-center gap-1 select-none"
                                    aria-label="Comments 110.5 Thousand">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 stroke-current text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2h-6l-5 5v-5H7a2 2 0 01-2-2v-2" />
                                    </svg>
                                    <span>{{ $article->comments_count }}K</span>
                                </div>
                                <button aria-label="Bookmark article"
                                    class="ml-auto p-1 rounded-md hover:bg-gray-100 transition-colors"
                                    title="Bookmark">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none"
                                        class="size-5 stroke-[#151924]" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path fill-rule="evenodd"
                                            d="M10 2c-1.716 0-3.408.106-5.07.31C3.806 2.45 3 3.414 3 4.517V17.25a.75.75 0 0 0 1.075.676L10 15.082l5.925 2.844A.75.75 0 0 0 17 17.25V4.517c0-1.103-.806-2.068-1.93-2.207A41.403 41.403 0 0 0 10 2Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </article>

    <!-- Overlay Modal comments -->
    <div id="commentsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end justify-center">
        <!-- Comments Modal Container -->
        <section aria-label="Comments section"
            class="w-full max-w-md bg-white rounded-t-3xl shadow-xl border border-gray-200" style="height: 85vh">
            <!-- Header -->
            <header class="flex items-center justify-between p-4 border-b border-gray-100">
                <h2 class="text-lg font-semibold flex items-center gap-1">
                    <span>Comments</span>
                    <span class="text-[#151924] font-bold">170.579</span>
                </h2>
                <div class="flex items-center gap-3 text-gray-400">
                    <!-- Filter icon -->
                    <button aria-label="Filter comments" class="hover:text-[#151924] transition">
                        <svg class="w-5 h-5 text-[#151924]-400" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <line x1="3" y1="5" x2="21" y2="5"></line>
                            <line x1="6" y1="12" x2="18" y2="12"></line>
                            <line x1="10" y1="19" x2="14" y2="19"></line>
                        </svg>
                    </button>
                    <!-- Close icon -->
                    <button id="closeModal" aria-label="Close comments" class="hover:text-[#151924] transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 stroke-current" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Add comment input -->
            <form class="flex items-center gap-3 p-4 border-b border-gray-100">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/e1675eb7-6ae6-4109-bec8-fd9073bfd64a.png"
                    alt="User profile picture with medium brown hair and friendly smile"
                    class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                    onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/00b61ed0-892c-440f-a50d-881aa7c906a2.png';" />
                <input type="text" aria-label="Add a comment" placeholder="Add a comment ..."
                    class="flex-grow border border-gray-200 rounded-full px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-[#151924] transition" />
            </form>

            <!-- Comments list -->
            <main class="overflow-y-auto px-4 pb-6 mt-3" style="height: calc(85vh - 144px)">
                <!-- Comment Card -->
                <article class="mb-6 border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow relative">
                    <header class="flex items-center gap-3 mb-2">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1073897f-25dc-4541-bb25-7f7334a67700.png"
                            alt="Portrait of Jenny Wilson, young woman with blonde hair and light makeup"
                            class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                            onerror="this.onerror=null;this.src='https://placehold.co/40x40?text=Profile+Image+Not+Found';" />
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">
                                Jenny Wilson
                            </h3>
                            <time class="text-gray-400 text-xs" datetime="2024-04-24">3 days ago</time>
                        </div>
                        <!-- More actions button -->
                        <button aria-label="More actions for Jenny Wilson's comment"
                            class="ml-auto text-gray-400 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-current" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="5" r="1" />
                                <circle cx="12" cy="12" r="1" />
                                <circle cx="12" cy="19" r="1" />
                            </svg>
                        </button>
                    </header>
                    <p class="text-gray-700 text-sm mb-3 border-t border-gray-200 pt-3">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore et dolore.
                    </p>
                    <footer class="flex items-center gap-6 text-xs text-gray-400 select-none">
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="size-5">
                                <path
                                    d="M1 8.25a1.25 1.25 0 1 1 2.5 0v7.5a1.25 1.25 0 1 1-2.5 0v-7.5ZM11 3V1.7c0-.268.14-.526.395-.607A2 2 0 0 1 14 3c0 .995-.182 1.948-.514 2.826-.204.54.166 1.174.744 1.174h2.52c1.243 0 2.261 1.01 2.146 2.247a23.864 23.864 0 0 1-1.341 5.974C17.153 16.323 16.072 17 14.9 17h-3.192a3 3 0 0 1-1.341-.317l-2.734-1.366A3 3 0 0 0 6.292 15H5V8h.963c.685 0 1.258-.483 1.612-1.068a4.011 4.011 0 0 1 2.166-1.73c.432-.143.853-.386 1.011-.814.16-.432.248-.9.248-1.388Z" />
                            </svg>
                            879
                        </button>
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="size-5">
                                <path
                                    d="M18.905 12.75a1.25 1.25 0 1 1-2.5 0v-7.5a1.25 1.25 0 0 1 2.5 0v7.5ZM8.905 17v1.3c0 .268-.14.526-.395.607A2 2 0 0 1 5.905 17c0-.995.182-1.948.514-2.826.204-.54-.166-1.174-.744-1.174h-2.52c-1.243 0-2.261-1.01-2.146-2.247.193-2.08.651-4.082 1.341-5.974C2.752 3.678 3.833 3 5.005 3h3.192a3 3 0 0 1 1.341.317l2.734 1.366A3 3 0 0 0 13.613 5h1.292v7h-.963c-.685 0-1.258.482-1.612 1.068a4.01 4.01 0 0 1-2.166 1.73c-.432.143-.853.386-1.011.814-.16.432-.248.9-.248 1.388Z" />
                            </svg>
                            68
                        </button>
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6">
                                <path fill-rule="evenodd"
                                    d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.68 3.348-3.97ZM6.75 8.25a.75.75 0 0 1 .75-.75h9a.75.75 0 0 1 0 1.5h-9a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            365
                        </button>
                    </footer>
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <button class="text-xs text-[#151924] mt-2 font-semibold hover:underline transition">
                            187 Reply
                        </button>
                    </div>
                </article>

                <!-- Comment Card -->
                <article class="mb-6 border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow relative">
                    <header class="flex items-center gap-3 mb-2">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1073897f-25dc-4541-bb25-7f7334a67700.png"
                            alt="Portrait of Jenny Wilson, young woman with blonde hair and light makeup"
                            class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                            onerror="this.onerror=null;this.src='https://placehold.co/40x40?text=Profile+Image+Not+Found';" />
                        <div>
                            <h3 class="font-semibold text-gray-900 text-sm">
                                Jenny Wilson
                            </h3>
                            <time class="text-gray-400 text-xs" datetime="2024-04-24">3 days ago</time>
                        </div>
                        <!-- More actions button -->
                        <button aria-label="More actions for Jenny Wilson's comment"
                            class="ml-auto text-gray-400 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-current" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="5" r="1" />
                                <circle cx="12" cy="12" r="1" />
                                <circle cx="12" cy="19" r="1" />
                            </svg>
                        </button>
                    </header>
                    <p class="text-gray-700 text-sm mb-3 border-t border-gray-200 pt-3">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore et dolore.
                    </p>
                    <footer class="flex items-center gap-6 text-xs text-gray-400 select-none">
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="size-5">
                                <path
                                    d="M1 8.25a1.25 1.25 0 1 1 2.5 0v7.5a1.25 1.25 0 1 1-2.5 0v-7.5ZM11 3V1.7c0-.268.14-.526.395-.607A2 2 0 0 1 14 3c0 .995-.182 1.948-.514 2.826-.204.54.166 1.174.744 1.174h2.52c1.243 0 2.261 1.01 2.146 2.247a23.864 23.864 0 0 1-1.341 5.974C17.153 16.323 16.072 17 14.9 17h-3.192a3 3 0 0 1-1.341-.317l-2.734-1.366A3 3 0 0 0 6.292 15H5V8h.963c.685 0 1.258-.483 1.612-1.068a4.011 4.011 0 0 1 2.166-1.73c.432-.143.853-.386 1.011-.814.16-.432.248-.9.248-1.388Z" />
                            </svg>
                            879
                        </button>
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="size-5">
                                <path
                                    d="M18.905 12.75a1.25 1.25 0 1 1-2.5 0v-7.5a1.25 1.25 0 0 1 2.5 0v7.5ZM8.905 17v1.3c0 .268-.14.526-.395.607A2 2 0 0 1 5.905 17c0-.995.182-1.948.514-2.826.204-.54-.166-1.174-.744-1.174h-2.52c-1.243 0-2.261-1.01-2.146-2.247.193-2.08.651-4.082 1.341-5.974C2.752 3.678 3.833 3 5.005 3h3.192a3 3 0 0 1 1.341.317l2.734 1.366A3 3 0 0 0 13.613 5h1.292v7h-.963c-.685 0-1.258.482-1.612 1.068a4.01 4.01 0 0 1-2.166 1.73c-.432.143-.853.386-1.011.814-.16.432-.248.9-.248 1.388Z" />
                            </svg>
                            68
                        </button>
                        <button class="flex items-center gap-1 hover:text-[#151924] transition">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6">
                                <path fill-rule="evenodd"
                                    d="M4.848 2.771A49.144 49.144 0 0 1 12 2.25c2.43 0 4.817.178 7.152.52 1.978.292 3.348 2.024 3.348 3.97v6.02c0 1.946-1.37 3.678-3.348 3.97a48.901 48.901 0 0 1-3.476.383.39.39 0 0 0-.297.17l-2.755 4.133a.75.75 0 0 1-1.248 0l-2.755-4.133a.39.39 0 0 0-.297-.17 48.9 48.9 0 0 1-3.476-.384c-1.978-.29-3.348-2.024-3.348-3.97V6.741c0-1.946 1.37-3.68 3.348-3.97ZM6.75 8.25a.75.75 0 0 1 .75-.75h9a.75.75 0 0 1 0 1.5h-9a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H7.5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            365
                        </button>
                    </footer>
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <button class="text-xs text-[#151924] mt-2 font-semibold hover:underline transition">
                            187 Reply
                        </button>
                    </div>
                </article>
            </main>
        </section>
    </div>

    <!-- Overlay Modal Share -->
    <div id="shareModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-end justify-center">
        <div class="bg-white rounded-t-3xl p-6 w-full max-w-md transform translate-y-full transition-transform duration-300"
            id="shareContent">
            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mb-4"></div>
            <h2 class="text-center font-semibold text-lg mb-6">Share</h2>
            <div class="grid grid-cols-4 gap-6 text-center">
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" class="w-12 h-12" />
                    <span class="text-sm mt-2">WhatsApp</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6f/Logo_of_Twitter.svg"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">Twitter</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">Facebook</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">Instagram</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Yahoo%21_icon.svg"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">Yahoo</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/TikTok_logo.svg"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">TikTok</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Chat_icon.png" class="w-12 h-12" />
                    <span class="text-sm mt-2">Chat</span>
                </div>
                <div class="flex flex-col items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/WeChat_logo.svg"
                        class="w-12 h-12" />
                    <span class="text-sm mt-2">WeChat</span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // modal comments
            const commentTrigger = document.getElementById("commentTrigger");
            const commentsModal = document.getElementById("commentsModal");
            const closeModal = document.getElementById("closeModal");

            // Klik input → tampilkan modal
            commentTrigger.addEventListener("focus", () => {
                commentsModal.classList.remove("hidden");
            });

            // Klik close → sembunyikan modal
            closeModal.addEventListener("click", () => {
                commentsModal.classList.add("hidden");
            });

            // Klik luar modal → sembunyikan modal
            commentsModal.addEventListener("click", (e) => {
                if (e.target === commentsModal) {
                    commentsModal.classList.add("hidden");
                }
            });

            // modal share
            const shareBtn = document.getElementById("shareBtn");
            const shareModal = document.getElementById("shareModal");
            const shareContent = document.getElementById("shareContent");

            // Buka modal
            shareBtn.addEventListener("click", () => {
                shareModal.classList.remove("hidden");
                setTimeout(() => {
                    shareContent.classList.remove("translate-y-full");
                }, 10);
            });

            // Tutup modal jika klik di luar konten
            shareModal.addEventListener("click", (e) => {
                if (e.target === shareModal) {
                    shareContent.classList.add("translate-y-full");
                    setTimeout(() => {
                        shareModal.classList.add("hidden");
                    }, 300);
                }
            });
        </script>
    @endpush
</x-ui.layout>
