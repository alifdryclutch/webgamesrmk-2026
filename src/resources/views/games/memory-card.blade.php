<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">
            🃏 Memory Card
        </h2>
    </x-slot>

    <div class="py-10">

        <div class="max-w-3xl mx-auto">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 text-center">

                <h1 class="text-4xl font-extrabold mb-2 text-gray-800 dark:text-white">
                    Memory Card
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mb-8">
                    Selesaikan semua pasangan sebelum waktu habis untuk naik level!
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-8 bg-gray-50 dark:bg-gray-900/40 p-4 rounded-xl">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Level</div>
                        <div id="levelCount" class="text-3xl font-bold text-indigo-600 mt-1">1</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Moves</div>
                        <div id="movesCount" class="text-3xl font-bold text-blue-600 mt-1">0</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pairs</div>
                        <div id="pairsCount" class="text-3xl font-bold text-green-600 mt-1">0 / 4</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sisa Waktu</div>
                        <div id="timeCount" class="text-3xl font-bold text-purple-600 mt-1">--</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Skor</div>
                        <div id="scoreCount" class="text-3xl font-bold text-amber-500 mt-1">0</div>
                    </div>
                </div>

                <div id="memoryBoard" class="grid gap-2 sm:gap-3 mx-auto mb-8 justify-center"></div>

                <div id="gameStatus" class="text-xl font-bold text-gray-700 dark:text-gray-300 min-h-[2rem] mb-6">
                    Klik kartu untuk mulai Level 1
                </div>

                <button
                    id="resetButton"
                    class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-blue-200 dark:shadow-none transition-all duration-150">
                    Main Ulang
                </button>

                <div class="mt-8 text-left bg-gray-50 dark:bg-gray-900/40 rounded-xl p-4">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white mb-3">Leaderboard Memory Card</h2>
                    <div id="leaderboardList" data-game="memory-card" class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                        Memuat leaderboard...
                    </div>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
