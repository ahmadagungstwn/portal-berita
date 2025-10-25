<section class="breaking-news-section px-4 mt-4">
    <div class="flex justify-between items-center mb-2">
        <h3 class="text-lg font-bold text-[#151924]">Trending News🔥</h3>
        <a class="text-gray-600 font-medium text-sm hover:underline" href="{{ route('page.tranding') }}">See all</a>
    </div>

    <div class="flex space-x-3 overflow-x-auto pb-3">
        @forelse ($trending as $article)
            <!-- card news -->
            <article class="bg-white rounded-xl shadow-md flex-shrink-0 w-64">
                <div class="relative p-2">
                    <img alt="Concert crowd" class="rounded-xl w-full h-32 object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD2mMdsatoayLeNwyykHoDo9lWO5KECZpk3AbjWVuALkVT_LeToxWG8WD4Hs-ctm6LctBFNBhC2kHECy5fvj3syXn-dEgKYUKt6Ic6HJIB8Amhc980mbde63UT0VUG8PPOScPJBkD_Acj3e5swMZCPF-LvkuinZ6t1xGtQupn3Lvdy0UI2VfwMFUXZpBP6E4oTOdcXjJWBpESYn0osIqL5r1ototxhRgcuu_VMosM5dgNjpmXEA7zarNTAj6tD5k2DgIfwP8d5-hG7E" />
                    <div class="bg-[#53565d] absolute top-4 right-4 p-1.5 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="white" class="size-4">
                            <path d="M3.75 2a.75.75 0 0 0-.75.75v10.5a.75.75 0 0 0 1.28.53L8 10.06l3.72
                                     3.72a.75.75 0 0 0 1.28-.53V2.75a.75.75 0 0 0-.75-.75h-8.5Z" />
                        </svg>
                    </div>
                </div>

                <div class="px-3 pb-3">
                    <a href="{{ route('article.detail', $article->slug) }}">
                        <h4 class="font-bold text-sm text-[#151924] leading-snug mb-2">
                            {{ Str::limit($article->title, 50) }}
                        </h4>
                    </a>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="bg-black text-white text-[10px] font-semibold px-2 py-0.5 rounded">
                            {{ $article->category->name ?? 'General' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center text-gray-500 text-xs">
                        <div class="flex items-center space-x-1">
                            <span class="material-icons text-xs">schedule</span>
                            <span>{{ $article->created_at->diffForHumans() }}</span>
                        </div>
                        <img alt="Author avatar" class="w-6 h-6 rounded-full"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzJ0tcfcbdeLi7AwDtZLm--ohhfspUXvxY8zmiF1L2hq_dGoys9dsiS5JJJkomVAOz5gwI2qykQ2ayVRcWTP2bBi1D9jYXr7x8yolvwmwcJkfNIYonSxRsPyiwG8M3IxmM1Zo3wa2J2_vIDDuPUyYFS3962cH1wkuh_ow9sawG3Yzp0fjS7aAXqZHMjw6-rIBdjctsVkxHyHxFLkGKb7WaJBMaGxIGhXGJ2a3rzagjfmTEzzbrOxpgdS7dZ5U9IVbePmtCbRCTfH4G" />
                    </div>
                </div>
            </article>
        @empty
            <p class="text-gray-400">Belum ada artikel trending.</p>
        @endforelse
    </div>
</section>
