<x-ui.layout title="Edit Profile - MyNewsApp">
    <!-- Top Bar -->
    <header class="flex items-center justify-between p-4 border-b border-gray-200 relative">
        <a href="{{ route('page.home') }}" aria-label="Back"
            class="w-10 h-10 rounded-xl flex justify-center items-center hover:bg-white transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Edit Profile</h1>
        <button aria-label="Options"
            class="bg-white w-10 h-10 rounded-xl flex justify-center items-center transition-colors text-[#151924]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                <circle cx="10" cy="4" r="2" />
                <circle cx="10" cy="10" r="2" />
                <circle cx="10" cy="16" r="2" />
            </svg>
        </button>
    </header>

    <form class="space-y-2 px-4" action="{{ route('page.my-profile-settings.update', $user->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Avatar Upload -->
        <div class="flex justify-center mb-4 mt-6">
            <div class="relative">
                <img id="avatarPreview"
                    src="{{ $user->avatar ? Storage::url($user->avatar) : asset('img/user-default.png') }}"
                    alt="Avatar" class="w-28 h-28 rounded-full object-cover shadow-lg" />

                <label for="avatar"
                    class="absolute bottom-0 right-0 bg-[#151924] border-2 border-white rounded-full p-1 text-white cursor-pointer hover:bg-white hover:text-[#151924] transition shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path
                            d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                    </svg>
                </label>
                <input type="file" name="avatar" id="avatar" class="hidden" accept="image/*">
            </div>
        </div>

        <!-- Full Name -->
        <div>
            <label for="name" class="block text-sm font-semibold mb-1 ml-2 text-gray-800">
                Full Name<span class="text-red-500">*</span>
            </label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                class="w-full rounded-xl border-2 px-4 py-2 text-gray-900 focus:ring-2 focus:ring-[#151924]" />
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold mb-1 ml-2 text-gray-800">
                Email<span class="text-red-500">*</span>
            </label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                class="w-full rounded-xl border-2 px-4 py-2 text-gray-900 focus:ring-2 focus:ring-[#151924]" />
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- About -->
        <div>
            <label for="about" class="block text-sm font-semibold mb-1 ml-2 text-gray-800">About</label>
            <textarea id="about" name="about" rows="3"
                class="w-full rounded-xl border-2 px-4 py-2 text-gray-900 focus:ring-2 focus:ring-[#151924]">{{ old('about', $user->about) }}</textarea>
            @error('about')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Website -->
        <div>
            <label for="website" class="block text-sm font-semibold mb-1 ml-2 text-gray-800">Website</label>
            <input id="website" name="website" type="url" value="{{ old('website', $user->website) }}"
                class="w-full rounded-xl border-2 px-4 py-2 text-gray-900 focus:ring-2 focus:ring-[#151924]" />
            @error('website')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Save Changes -->
        <div>
            <button type="submit"
                class="w-full mb-6 mt-3 bg-[#151924] hover:bg-transparent border-2 border-[#151924] rounded-xl py-3 text-white font-semibold text-lg transition hover:text-[#151924]">
                Save Changes
            </button>
        </div>
    </form>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const avatarInput = document.getElementById("avatar");
                const avatarPreview = document.getElementById("avatarPreview");

                avatarInput.addEventListener("change", function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            avatarPreview.src = e.target.result;
                        };
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            });
        </script>
    @endpush
</x-ui.layout>
