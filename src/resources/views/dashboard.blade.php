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
                    <p class="text-3xl font-bold">{{ $gamesPlayed }}</p>
                </div>


                <div class="bg-white p-4 rounded shadow">
                    <h4>Wins</h4>
                    <p class="text-3xl font-bold">{{ $wins }}</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h4>Losses</h4>
                    <p class="text-3xl font-bold">{{ $losses }}</p>
                </div>

                <div class="bg-white p-4 rounded shadow">
                    <h4>Win Rate</h4>
                    <p class="text-3xl font-bold">{{ $winRate }}%</p>
                </div>

            </div>
            
        <div class="mt-8">
            <a href="/games"
                class="bg-blue-600 text-white px-4 py-2 rounded">
        Main Game
            </a>
        </div>

        <div class="mt-8 bg-white shadow rounded p-6">
            <h3 class="text-xl font-bold mb-4">Top Player Berdasarkan Statistik</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Player</th>
                            <th class="py-2">Main</th>
                            <th class="py-2">Menang</th>
                            <th class="py-2">Total Skor</th>
                            <th class="py-2">Skor Terbaik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topPlayers as $player)
                            <tr class="border-b last:border-b-0">
                                <td class="py-2 font-semibold">{{ $player->name }}</td>
                                <td class="py-2">{{ $player->games_played }}</td>
                                <td class="py-2">{{ $player->wins }}</td>
                                <td class="py-2">{{ $player->total_score }}</td>
                                <td class="py-2">{{ $player->best_score }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-4 text-gray-500" colspan="5">Belum ada data permainan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        </div>
    </div>
</x-app-layout>
