<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white shadow rounded p-6 mb-6">
                <h3 class="text-2xl font-bold">
                    Halo, {{ auth()->user()->name }} 👋
                </h3>

                <p>Selamat datang di Web Games RMK</p>
            </div>

            <div class="grid grid-cols-4 gap-4">

                <div class="bg-white p-4 rounded shadow">
                    <h4>Games Played</h4>
                    <p class="text-3xl font-bold">0</p>
                </div>


                <div class="bg-white p-4 rounded shadow">
                    <h4>Wins</h4>
                    <p class="text-3xl font-bold">0</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h4>Losses</h4>
                    <p class="text-3xl font-bold">0</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h4>Win Rate</h4>
                    <p class="text-3xl font-bold">0%</p>
                </div>

            </div>
            
        <div class="mt-8">
            <a href="/games"
                class="bg-blue-600 text-white px-4 py-2 rounded">
        Main Game
            </a>
        </div>

        </div>
    </div>
</x-app-layout>