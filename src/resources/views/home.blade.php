
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Games RMK</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-150">

<!-- Navbar -->

<nav class="bg-white dark:bg-gray-800 shadow border-b border-gray-100 dark:border-gray-700">

    <div class="max-w-7xl mx-auto flex justify-between items-center p-5">

        <h1 class="text-2xl font-bold text-blue-600 dark:text-blue-400">
            Web Games RMK
        </h1>

        <div class="flex items-center space-x-4">

            <!-- Theme Toggle -->
            <div x-data="{
                darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)
            }" x-init="
                $watch('darkMode', val => {
                    if (val) {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    }
                })
            ">
                <button @click="darkMode = !darkMode" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg text-sm p-2 transition-colors duration-150" aria-label="Toggle theme">
                    <!-- Moon Icon -->
                    <svg x-show="!darkMode" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <!-- Sun Icon -->
                    <svg x-show="darkMode" style="display: none;" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
            </div>

            @auth

                <a href="{{ route('dashboard') }}"
                    class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                    Dashboard
                </a>

            @else

                <a href="{{ route('login') }}"
                    class="text-gray-700 dark:text-gray-300 font-medium hover:text-gray-900 dark:hover:text-white transition-colors">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Register
                </a>

            @endauth

        </div>

    </div>

</nav>

<!-- Hero -->

<section class="text-center py-20">

    <h2 class="text-5xl font-extrabold text-gray-900 dark:text-white">

        Welcome to Web Games RMK

    </h2>

    <p class="mt-5 text-gray-600 dark:text-gray-400 text-lg">

        Play exciting web games anywhere.

    </p>

    <a href="{{ route('games.index') }}"
        class="mt-8 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl shadow-md shadow-blue-200 dark:shadow-none transition-all duration-150 active:scale-95">

        Play Now

    </a>

</section>

<!-- Games -->

<section class="max-w-7xl mx-auto px-6 pb-12">

    <h2 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white">

        Featured Games

    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        @forelse($games as $game)

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 flex flex-col justify-between transition-all duration-150">

                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">

                        {{ $game->title }}

                    </h3>

                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed mb-4">

                        {{ \Illuminate\Support\Str::limit($game->description, 100) }}

                    </p>
                </div>

                <div>
                    <a href="{{ route('games.index') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition-colors duration-150">

                        Play

                    </a>
                </div>

            </div>

        @empty

            <p class="text-gray-500 dark:text-gray-400">Belum ada game.</p>

        @endforelse

    </div>

</section>

<section class="max-w-7xl mx-auto px-6 pb-20">
    <x-global-leaderboard :players="$globalTopPlayers" />
</section>

</body>
</html>
