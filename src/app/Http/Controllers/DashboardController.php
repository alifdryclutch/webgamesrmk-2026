<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameHistory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
     public function index()
    {
        $games = Game::where('is_active', true)->get();
        $user = auth()->user();
        $gamesPlayed = GameHistory::where('user_id', $user->id)->count();
        $wins = GameHistory::where('user_id', $user->id)->where('result', 'win')->count();
        $losses = GameHistory::where('user_id', $user->id)->where('result', 'lose')->count();
        $winRate = $gamesPlayed > 0 ? round(($wins / $gamesPlayed) * 100) : 0;

        $topPlayers = GameHistory::query()
            ->select([
                'users.name',
                DB::raw('COUNT(*) as games_played'),
                DB::raw("SUM(CASE WHEN game_histories.result = 'win' THEN 1 ELSE 0 END) as wins"),
                DB::raw('SUM(game_histories.score) as total_score'),
                DB::raw('MAX(game_histories.score) as best_score'),
            ])
            ->join('users', 'users.id', '=', 'game_histories.user_id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_score')
            ->orderByDesc('wins')
            ->limit(5)
            ->get();

        return view('dashboard', compact('games', 'gamesPlayed', 'wins', 'losses', 'winRate', 'topPlayers'));
    }
}
