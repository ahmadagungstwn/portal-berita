<x-ui.layout title="See All - MyNewsApp">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.home') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Trending</h1>
        <button aria-label="Options"
            class="bg-white w-10 h-10 rounded-xl flex justify-center items-center transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                <circle cx="10" cy="4" r="2" />
                <circle cx="10" cy="10" r="2" />
                <circle cx="10" cy="16" r="2" />
            </svg>
            </bu>
    </header>

    <main class="flex-1 overflow-y-auto p-4 scrollbar-thin">
        @foreach ($trending as $article)
            <article class="relative rounded-xl overflow-hidden shadow-lg cursor-pointer select-none group mb-3"
                role="article" aria-label="Joe Biden in Press Conference USA...">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3a67bbb0-16e1-4c8c-89da-53ccec578814.png"
                    alt="{{ $article->title }}"
                    class="w-full h-40 object-cover sm:h-48 group-hover:scale-105 transition-transform duration-300"
                    onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/43fc1576-6c8c-40a2-911d-6210cac1f8f9.png';" />
                <div
                    class="absolute bottom-0 left-0 right-0 px-5 pb-5 pt-3 bg-gradient-to-t from-black/70 to-transparent text-white">
                    <a href="{{ route('article.detail', $article->slug) }}">
                        <h3 class="font-semibold text-base sm:text-lg truncate">
                            {{ $article->title }}
                        </h3>
                    </a>
                    <a href="{{ route('article.detail', $article->slug) }}" aria-label="Read Now"
                        class="mt-2 inline-block bg-white text-[#151924] px-5 py-2 rounded-lg text-xs sm:text-sm font-bold hover:bg-gray-200 transition-colors">
                        Read Now
                    </a>
                </div>
            </article>
        @endforeach
    </main>

    {{-- <!-- Bottom Navigation --}}
    <x-ui.bottom-navigation />

</x-ui.layout>
