<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">
            🐍 Snake Game
        </h2>
    </x-slot>

    <div class="py-10">

        <div class="max-w-2xl mx-auto">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 text-center">

                <h1 class="text-4xl font-extrabold mb-2 text-gray-800 dark:text-white">
                    Snake Game
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Eat the food and avoid hitting the walls!</p>

                <!-- Score Display -->
                <div class="grid grid-cols-2 gap-4 mb-8 bg-gray-50 dark:bg-gray-900/40 p-4 rounded-xl">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Score</div>
                        <div id="score" class="text-3xl font-bold text-green-600 mt-1">0</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Best Score</div>
                        <div id="bestScore" class="text-3xl font-bold text-blue-600 mt-1">0</div>
                    </div>
                </div>

                <!-- Game Canvas -->
                <div class="mb-8 flex justify-center">
                    <canvas 
                        id="snakeCanvas" 
                        width="400" 
                        height="400" 
                        class="border-4 border-gray-800 dark:border-gray-200 bg-black rounded-lg shadow-lg">
                    </canvas>
                </div>

                <!-- Status Message -->
                <div id="gameStatus" class="text-xl font-bold text-green-600 h-8 mb-6">
                    Press START to play
                </div>

                <!-- Control Buttons -->
                <div class="flex gap-4 justify-center mb-6">
                    <button
                        id="startButton"
                        class="bg-green-600 hover:bg-green-700 active:scale-95 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-green-200 dark:shadow-none transition-all duration-150">
                        START
                    </button>
                    <button
                        id="pauseButton"
                        class="bg-yellow-600 hover:bg-yellow-700 active:scale-95 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-yellow-200 dark:shadow-none transition-all duration-150 disabled:opacity-50"
                        disabled>
                        PAUSE
                    </button>
                    <button
                        id="resetButton"
                        class="border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 active:scale-95 text-gray-600 dark:text-gray-300 font-semibold px-6 py-3 rounded-xl transition-all duration-150">
                        RESET
                    </button>
                </div>

                <!-- Arrow Keys Instructions -->
                <div class="text-sm text-gray-500 dark:text-gray-400 p-4 bg-gray-50 dark:bg-gray-900/40 rounded-lg">
                    📌 Use arrow keys or WASD to control the snake
                </div>

                <div class="mt-8 text-left bg-gray-50 dark:bg-gray-900/40 rounded-xl p-4">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-3">Leaderboard Snake</h2>
                    <div id="leaderboardList" data-game="snake" class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                        Memuat leaderboard...
                    </div>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
