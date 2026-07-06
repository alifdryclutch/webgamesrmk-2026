@props(['players' => collect()])

<section class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-5">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Leaderboard Player Terbaik</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ranking berdasarkan total skor, kemenangan, dan aktivitas bermain.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400">
                    <th class="py-3 pr-4">Rank</th>
                    <th class="py-3 pr-4">Player</th>
                    <th class="py-3 pr-4">Main</th>
                    <th class="py-3 pr-4">Menang</th>
                    <th class="py-3 pr-4">Win Rate</th>
                    <th class="py-3 pr-4">Total Skor</th>
                    <th class="py-3">Skor Terbaik</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($players as $player)
                    <tr class="border-b border-gray-100 dark:border-gray-700 last:border-b-0">
                        <td class="py-3 pr-4 font-bold text-blue-600 dark:text-blue-400">#{{ $loop->iteration }}</td>
                        <td class="py-3 pr-4 font-semibold text-gray-900 dark:text-white">{{ $player->name }}</td>
                        <td class="py-3 pr-4 text-gray-700 dark:text-gray-300">{{ $player->games_played }}</td>
                        <td class="py-3 pr-4 text-gray-700 dark:text-gray-300">{{ $player->wins }}</td>
                        <td class="py-3 pr-4 text-gray-700 dark:text-gray-300">{{ $player->win_rate }}%</td>
                        <td class="py-3 pr-4 font-bold text-green-600">{{ $player->total_score }}</td>
                        <td class="py-3 font-bold text-amber-500">{{ $player->best_score }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-5 text-gray-500 dark:text-gray-400" colspan="7">Belum ada data leaderboard. Mainkan game untuk mengisi ranking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
