<x-ui.layout title="Search - MyNewsApp">
    <!-- Header -->
    <header class="flex justify-between items-center border-b border-gray-200 px-5 py-4">
        <div class="flex items-center space-x-2">
            <div
                class="w-7 h-7 bg-[#151924] rounded-full flex items-center justify-center text-white font-bold text-lg select-none">
                6
            </div>
            <h1 class="text-lg font-semibold text-gray-900">My Profile</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('page.my-profile-settings.edit', $user->id) }}" aria-label="Edit profile"
                class="p-2 bg-white rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#151924]" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path
                        d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                </svg>
            </a>
            <a href="{{ route('page.my-profile-settings', $user->id) }}" aria-label="Settings"
                class="p-2 bg-white rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#151924]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path fill-rule="evenodd"
                        d="M11.828 2.25c-.916 0-1.699.663-1.85 1.567l-.091.549a.798.798 0 0 1-.517.608 7.45 7.45 0 0 0-.478.198.798.798 0 0 1-.796-.064l-.453-.324a1.875 1.875 0 0 0-2.416.2l-.243.243a1.875 1.875 0 0 0-.2 2.416l.324.453a.798.798 0 0 1 .064.796 7.448 7.448 0 0 0-.198.478.798.798 0 0 1-.608.517l-.55.092a1.875 1.875 0 0 0-1.566 1.849v.344c0 .916.663 1.699 1.567 1.85l.549.091c.281.047.508.25.608.517.06.162.127.321.198.478a.798.798 0 0 1-.064.796l-.324.453a1.875 1.875 0 0 0 .2 2.416l.243.243c.648.648 1.67.733 2.416.2l.453-.324a.798.798 0 0 1 .796-.064c.157.071.316.137.478.198.267.1.47.327.517.608l.092.55c.15.903.932 1.566 1.849 1.566h.344c.916 0 1.699-.663 1.85-1.567l.091-.549a.798.798 0 0 1 .517-.608 7.52 7.52 0 0 0 .478-.198.798.798 0 0 1 .796.064l.453.324a1.875 1.875 0 0 0 2.416-.2l.243-.243c.648-.648.733-1.67.2-2.416l-.324-.453a.798.798 0 0 1-.064-.796c.071-.157.137-.316.198-.478.1-.267.327-.47.608-.517l.55-.091a1.875 1.875 0 0 0 1.566-1.85v-.344c0-.916-.663-1.699-1.567-1.85l-.549-.091a.798.798 0 0 1-.608-.517 7.507 7.507 0 0 0-.198-.478.798.798 0 0 1 .064-.796l.324-.453a1.875 1.875 0 0 0-.2-2.416l-.243-.243a1.875 1.875 0 0 0-2.416-.2l-.453.324a.798.798 0 0 1-.796.064 7.462 7.462 0 0 0-.478-.198.798.798 0 0 1-.517-.608l-.091-.55a1.875 1.875 0 0 0-1.85-1.566h-.344ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z"
                        clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </header>

    <section class="flex flex-col items-center mt-6 px-6 text-center">
        <div class="relative inline-block">
            <img src="{{ $user->avatar ? Storage::url($user->avatar) : asset('img/user-default.png') }}"
                alt="{{ $user->name }}" class="w-28 h-28 rounded-full object-cover shadow-lg"
                onerror="this.onerror=null; this.src='https://via.placeholder.com/150';" />
        </div>
        <h2 class="text-xl font-semibold mt-4">{{ strtoupper($user->name) }}</h2>
        <p class="text-gray-600 mt-2 max-w-xs">
            {{ $user->about }}
        </p>
    </section>

    <!-- Stats -->
    <section class="flex justify-around border-t border-b border-gray-200 mt-6 py-4 px-6 text-center text-gray-700">
        <div>
            <p class="font-bold text-lg text-gray-900">{{ $totalArticles }}</p>
            <p class="text-xs mt-1">News</p>
        </div>
        <div class="border-l border-r border-gray-300 px-6">
            <p class="font-bold text-lg text-gray-900">2.279</p>
            <p class="text-xs mt-1">Followers</p>
        </div>
        <div>
            <p class="font-bold text-lg text-gray-900">178</p>
            <p class="text-xs mt-1">Following</p>
        </div>
    </section>

    <!-- Website Button -->
    <div class="my-5 px-6">
        <a href="{{ $user->website }} ?? '#'" target="_blank" aria-label="Visit Website"
            class="bg-[#ece0e0] w-full flex items-center justify-center space-x-2 border border-[#151924] rounded-xl py-3 text-[#151924] font-semibold transition hover:bg-white">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path
                    d="M21.721 12.752a9.711 9.711 0 0 0-.945-5.003 12.754 12.754 0 0 1-4.339 2.708 18.991 18.991 0 0 1-.214 4.772 17.165 17.165 0 0 0 5.498-2.477ZM14.634 15.55a17.324 17.324 0 0 0 .332-4.647c-.952.227-1.945.347-2.966.347-1.021 0-2.014-.12-2.966-.347a17.515 17.515 0 0 0 .332 4.647 17.385 17.385 0 0 0 5.268 0ZM9.772 17.119a18.963 18.963 0 0 0 4.456 0A17.182 17.182 0 0 1 12 21.724a17.18 17.18 0 0 1-2.228-4.605ZM7.777 15.23a18.87 18.87 0 0 1-.214-4.774 12.753 12.753 0 0 1-4.34-2.708 9.711 9.711 0 0 0-.944 5.004 17.165 17.165 0 0 0 5.498 2.477ZM21.356 14.752a9.765 9.765 0 0 1-7.478 6.817 18.64 18.64 0 0 0 1.988-4.718 18.627 18.627 0 0 0 5.49-2.098ZM2.644 14.752c1.682.971 3.53 1.688 5.49 2.099a18.64 18.64 0 0 0 1.988 4.718 9.765 9.765 0 0 1-7.478-6.816ZM13.878 2.43a9.755 9.755 0 0 1 6.116 3.986 11.267 11.267 0 0 1-3.746 2.504 18.63 18.63 0 0 0-2.37-6.49ZM12 2.276a17.152 17.152 0 0 1 2.805 7.121c-.897.23-1.837.353-2.805.353-.968 0-1.908-.122-2.805-.353A17.151 17.151 0 0 1 12 2.276ZM10.122 2.43a18.629 18.629 0 0 0-2.37 6.49 11.266 11.266 0 0 1-3.746-2.504 9.754 9.754 0 0 1 6.116-3.985Z" />
            </svg>
            <span>Website</span>
        </a>
    </div>

    <!-- Tabs -->
    <nav class="px-6 flex border-b border-gray-200 text-gray-800 font-semibold mb-3">
        <button aria-current="page"
            class="pb-3 text-[#151924] border-b-2 border-[#151924] flex-1 text-center focus:outline-none">
            Top News
        </button>
        <button class="pb-3 flex-1 text-center hover:text-[#151924] focus:outline-none">
            Recent
        </button>
    </nav>

    <!-- News Articles List -->
    <div class="mb-24">
        <x-ui.news-card :articles="$articles" />
    </div>

    <!-- Bottom Navigation -->
    <x-ui.bottom-navigation />

</x-ui.layout>
