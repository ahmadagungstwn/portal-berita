{{-- <x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded-sm dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-xs focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-hidden focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Berita - Login</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#eff0eb] min-h-screen flex flex-col justify-center px-6 sm:px-12 md:px-20 lg:px-32">
    <main class="max-w-md w-full mx-auto">
        <!-- Logo -->
        <div class="flex flex-col items-center">
            <div class="rounded-full bg-[#151924] w-20 h-20 flex items-center justify-center relative drop-shadow-md">
                <span class="text-white text-4xl font-bold select-none">b</span>
            </div>
            <span class="mt-2 text-[#151924] text-2xl font-bold select-none">Berita</span>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mt-4 p-3 text-sm text-green-600 bg-green-100 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        <!-- Errors -->
        @if ($errors->any())
            <div class="mt-4 p-3 text-sm text-red-600 bg-red-100 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4" autocomplete="off">
            @csrf

            <h2 class="text-center text-gray-900 text-xl font-semibold select-none">
                Let’s Sign You In
            </h2>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-800 mb-1 ml-1">
                    Email<span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <!-- Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25
                            2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25
                            0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25
                            2.25m19.5 0v.243a2.25 2.25 0 0
                            1-1.07 1.916l-7.5 4.615a2.25
                            2.25 0 0 1-2.36 0L3.32 8.91a2.25
                            2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="Email"
                        class="block w-full rounded-xl border border-gray-300 pl-10 pr-4 py-3 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gray-300 transition duration-150 outline-none" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-800 mb-1 ml-1">
                    Password<span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <!-- Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M15.75 1.5a6.75 6.75 0 0 0-6.651 7.906c.067.39-.032.717-.221.906l-6.5 6.499a3 3 0 0 0-.878 2.121v2.818c0 .414.336.75.75.75H6a.75.75 0 0 0 .75-.75v-1.5h1.5A.75.75 0 0 0 9 19.5V18h1.5a.75.75 0 0 0 .53-.22l2.658-2.658c.19-.189.517-.288.906-.22A6.75 6.75 0 1 0 15.75 1.5Zm0 3a.75.75 0 0 0 0 1.5A2.25 2.25 0 0 1 18 8.25a.75.75 0 0 0 1.5 0 3.75 3.75 0 0 0-3.75-3.75Z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input id="password" type="password" name="password" required placeholder="Password"
                        class="block w-full rounded-xl border border-gray-300 pl-10 pr-4 py-3 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gray-300 transition duration-150 outline-none" />
                </div>
            </div>

            <div class="flex items-center justify-between">
                <!-- Remember Me -->
                <div class="flex items-center space-x-2">
                    <input id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-gray-400 focus:ring-gray-300" />
                    <label for="remember" class="text-sm text-gray-800 select-none">Remember me</label>
                </div>

                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-500 hover:underline">
                        Forgot your password?
                    </a>
                @endif
            </div>


            <!-- Submit -->
            <button type="submit"
                class="w-full py-3 rounded-xl bg-[#151924] text-white font-semibold hover:bg-[#0f121c] focus:ring-4 focus:ring-gray-300 transition duration-150">
                Sign In
            </button>
        </form>

        <!-- Separator -->
        <div class="mt-6 mb-6 flex items-center justify-center text-gray-500 text-sm">
            <span>or continue with</span>
        </div>

        <!-- Social Buttons -->
        <div class="flex gap-4">
            <!-- Facebook -->
            <button aria-label="Continue with Facebook" type="button"
                class="flex-1 flex items-center justify-center gap-3 border border-gray-300 rounded-xl px-4 py-3 text-gray-900 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-300 transition">
                <svg class="w-5 h-5 text-blue-700 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path
                        d="M22.675 0h-21.35C.597 0 0 .597 0 1.333v21.333C0 23.403.597 24 1.325 24H12.82v-9.294H9.692v-3.622h3.127V8.41c0-3.1 1.894-4.788 4.66-4.788 1.325 0 2.465.099 2.797.143v3.24l-1.919.001c-1.504 0-1.796.713-1.796 1.763v2.313h3.588l-.467 3.622h-3.12V24h6.116c.73 0 1.324-.597 1.324-1.334V1.334c0-.736-.594-1.334-1.324-1.334z" />
                </svg>
                <span class="font-medium">Facebook</span>
            </button>

            <!-- Google -->
            <button aria-label="Continue with Google" type="button"
                class="flex-1 flex items-center justify-center gap-3 border border-gray-300 rounded-xl px-4 py-3 text-gray-900 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-300 transition">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 533.5 544.3" aria-hidden="true">
                    <path fill="#4285f4"
                        d="M533.5 278.4c0-17.2-1.5-33.7-4.4-49.8H272v94.4h146.9c-6.3 34-25 62.8-53.3 82v68h85.9c50.4-46.4 79.9-114.7 79.9-194.6z" />
                    <path fill="#34a853"
                        d="M272 544.3c72.5 0 133.4-24 177.8-65.3l-85.9-68c-23.8 15.9-54.3 25.4-91.9 25.4-70.7 0-130.5-47.7-152-111.6H32.3v69.9c44.4 87.8 135.4 149.6 239.7 149.6z" />
                    <path fill="#fbbc04"
                        d="M120 320.8c-11-32.9-11-68.7 0-101.6V149.3H32.3c-43.1 85.4-43.1 186.3 0 271.7l87.7-69.9z" />
                    <path fill="#ea4335"
                        d="M272 107.7c39.3 0 74.5 13.5 102.3 40.2l76.6-76.6C401 24.4 344.6 0 272 0 167.7 0 76.6 61.8 32.3 149.3l87.7 69.9c21.4-63.9 81.2-111.5 152-111.5z" />
                </svg>
                <span class="font-medium">Google</span>
            </button>
        </div>

        <!-- Sign in link -->
        <p class="mt-8 text-center text-gray-500 text-sm">
            Already have an account?
            <a href="{{ route('register') }}"
                class="text-blue-400 hover:text-blue-500 font-semibold focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-300 rounded">Sign
                up</a>
        </p>


    </main>
</body>

</html>
