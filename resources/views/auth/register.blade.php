<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Berita - Create Account</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#eff0eb] min-h-screen flex flex-col justify-center px-6 sm:px-12 md:px-20 lg:px-32">
    <main class="max-w-md w-full mx-auto">
        <!-- Logo and brand -->
        <div class="flex flex-col items-center">
            <div class="rounded-full bg-[#151924] w-20 h-20 flex items-center justify-center relative drop-shadow-md">
                <span class="text-white text-4xl font-bold select-none">b</span>
                <svg class="absolute -top-5 -left-5 w-10 h-10 opacity-50" viewBox="0 0 30 30" fill="">
                    <circle cx="10" cy="10" r="10" />
                </svg>
                <svg class="absolute bottom-0 right-0 w-6 h-6 opacity-40" viewBox="0 0 20 20" fill="">
                    <ellipse cx="10" cy="10" rx="10" ry="7" />
                </svg>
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
        <form method="POST" action="{{ route('register') }}" class="space-y-4" autocomplete="off">
            @csrf

            <h2 class="text-center text-gray-900 text-xl font-semibold select-none">
                Create an Account
            </h2>

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-800 mb-1 ml-1">
                    Name<span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <!-- Icon kiri -->
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>

                    <!-- Input dengan padding kiri lebih besar -->
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        placeholder="Your Name"
                        class="block w-full rounded-xl border border-gray-300 pl-10 pr-4 py-3 
                   text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gray-300 
                   transition duration-150 outline-none" />
                </div>
            </div>


            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-800 mb-1 ml-1">
                    Email<span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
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
                        placeholder="Your Email"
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

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-800 mb-1 ml-1">
                    Confirm Password<span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M15.75 1.5a6.75 6.75 0 0 0-6.651 7.906c.067.39-.032.717-.221.906l-6.5 6.499a3 3 0 0 0-.878 2.121v2.818c0 .414.336.75.75.75H6a.75.75 0 0 0 .75-.75v-1.5h1.5A.75.75 0 0 0 9 19.5V18h1.5a.75.75 0 0 0 .53-.22l2.658-2.658c.19-.189.517-.288.906-.22A6.75 6.75 0 1 0 15.75 1.5Zm0 3a.75.75 0 0 0 0 1.5A2.25 2.25 0 0 1 18 8.25a.75.75 0 0 0 1.5 0 3.75 3.75 0 0 0-3.75-3.75Z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="Confirm Password"
                        class="block w-full rounded-xl border border-gray-300 pl-10 pr-4 py-3 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gray-300 transition duration-150 outline-none" />
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-full py-3 mt-4 rounded-xl bg-[#151924] text-white font-semibold hover:bg-[#0f121c] focus:ring-4 focus:ring-gray-300 transition duration-150">
                Sign Up
            </button>
        </form>

        <!-- Login Link -->
        <p class="mt-8 text-center text-gray-500 text-sm">
            Already have an account?
            <a href="{{ route('login') }}"
                class="text-blue-400 hover:text-blue-500 font-semibold focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-300 rounded">
                Sign in
            </a>
        </p>
    </main>
</body>

</html>
