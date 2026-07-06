<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white">
            Daftar Game
        </h1>

        <div class="grid md:grid-cols-3 gap-4">

            @foreach($games as $game)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 flex flex-col justify-between transition-all duration-150">

                    <div>
                        <h2 class="font-bold text-xl text-gray-900 dark:text-white mb-2">
                            {{ $game->title }}
                        </h2>

                        <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-4">
                            {{ $game->description }}
                        </p>
                    </div>

                    <div>
                        <a href="{{ $game->game_url ? url($game->game_url) : '#' }}"
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition-colors duration-150">
                            Mainkan
                        </a>
                    </div>

                </div>
            @endforeach

        </div>

        <div class="mt-8">
            <x-global-leaderboard :players="$globalTopPlayers" />
        </div>

    </div>

</x-app-layout>
