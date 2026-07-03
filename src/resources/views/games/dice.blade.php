<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">
            🎲 Dice Game
        </h2>
    </x-slot>

    <div class="py-10">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 text-center">

                <h1 class="text-4xl font-extrabold mb-8 text-gray-800 dark:text-white">
                    Dice Game
                </h1>

                <div class="grid grid-cols-2 gap-8">

                    <div>

                        <h3 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">
                            You
                        </h3>

                        <div id="playerDice"
                             class="text-7xl">
                            🎲
                        </div>

                    </div>

                    <div>

                        <h3 class="text-xl font-semibold mb-4 text-gray-700 dark:text-gray-200">
                            Computer
                        </h3>

                        <div id="computerDice"
                             class="text-7xl">
                            🎲
                        </div>

                    </div>

                </div>

                <button
                    id="rollButton"
                    class="mt-10 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl shadow-md shadow-blue-200 dark:shadow-none transition-all duration-150 active:scale-95">
                    Roll Dice
                </button>

                <div
                    id="result"
                    class="mt-8 text-2xl font-bold text-gray-800 dark:text-white">
                </div>

            </div>

        </div>

    </div>

</x-app-layout>