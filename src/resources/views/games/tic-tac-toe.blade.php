<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold flex items-center gap-2">
            ❌ Tic Tac Toe ⭕
        </h2>
    </x-slot>

    <div class="py-10">

        <div class="max-w-xl mx-auto">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 text-center border border-gray-100 dark:border-gray-700">

                <h1 class="text-4xl font-extrabold mb-2 text-gray-800 dark:text-white tracking-tight">
                    Tic Tac Toe
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Play against the computer or a friend!</p>

                <!-- Mode Selection -->
                <div class="flex justify-center mb-6">
                    <div class="bg-gray-100 dark:bg-gray-900 p-1 rounded-xl flex gap-1">
                        <button id="modeComputer" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all shadow-sm bg-white dark:bg-gray-700 text-blue-600 dark:text-blue-400">
                            🤖 vs Computer
                        </button>
                        <button id="modePlayer" class="px-4 py-2 rounded-lg text-sm font-semibold transition-all text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                            👥 vs Friend
                        </button>
                    </div>
                </div>

                <!-- Scoreboard -->
                <div class="grid grid-cols-3 gap-4 mb-8 bg-gray-50 dark:bg-gray-900/40 p-4 rounded-xl">
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Player X</div>
                        <div id="scoreX" class="text-2xl font-bold text-blue-600 mt-1">0</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Draws</div>
                        <div id="scoreDraws" class="text-2xl font-bold text-gray-600 dark:text-gray-300 mt-1">0</div>
                    </div>
                    <div>
                        <div id="scoreOPlayerName" class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Computer (O)</div>
                        <div id="scoreO" class="text-2xl font-bold text-red-500 mt-1">0</div>
                    </div>
                </div>

                <!-- Board -->
                <div class="bg-gray-100 dark:bg-gray-900 p-3 rounded-3xl max-w-[320px] mx-auto mb-8 shadow-inner">
                    <div class="grid grid-cols-3 gap-3">
                        @for ($i = 0; $i < 9; $i++)
                            <button 
                                data-index="{{ $i }}"
                                class="tictactoe-cell w-24 h-24 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 active:bg-gray-100 dark:active:bg-gray-900 text-gray-950 dark:text-white rounded-2xl flex items-center justify-center text-4xl font-black shadow-sm transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            ></button>
                        @endfor
                    </div>
                </div>

                <!-- Status Message -->
                <div id="status" class="text-xl font-bold text-gray-700 dark:text-gray-300 h-8 mb-6">
                    Your Turn (X)
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 justify-center">
                    <button
                        id="resetButton"
                        class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-blue-200 dark:shadow-none transition-all duration-150">
                        Reset Board
                    </button>
                    <button
                        id="resetScoresButton"
                        class="border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-705 dark:hover:bg-gray-700 active:scale-95 text-gray-600 dark:text-gray-300 font-semibold px-6 py-3 rounded-xl transition-all duration-150">
                        Reset Scores
                    </button>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
