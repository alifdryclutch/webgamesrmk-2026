<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\GameHistory;
use Illuminate\Support\Facades\DB;

class GameController extends Controller  
{
public function index()
    {
        $games = Game::where('is_active', true)->get();
        return view('games.index', compact('games'));
    }

    public function storeResult(Request $request)
    {
        $data = $request->validate([
            'game' => 'required|string',
            'result' => 'required|in:win,lose,draw',
            'score' => 'nullable|integer',
        ]);

        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $game = Game::where('slug', $data['game'])
            ->orWhere('game_url', $data['game'])
            ->first();

        if (! $game) {
            // try with leading slash
            $game = Game::where('game_url', '/games/' . ltrim($data['game'], '/'))->first();
        }

        if (! $game) {
            return response()->json(['message' => 'Game not found'], 404);
        }

        GameHistory::create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'result' => $data['result'],
            'score' => $data['score'] ?? 0,
        ]);

        return response()->json(['message' => 'Recorded']);
    }

    public function leaderboard(string $game)
    {
        $game = Game::where('slug', $game)
            ->orWhere('game_url', '/games/' . ltrim($game, '/'))
            ->firstOrFail();

        $leaderboard = GameHistory::query()
            ->select([
                'users.id',
                'users.name',
                DB::raw('MAX(game_histories.score) as best_score'),
                DB::raw('COUNT(*) as plays'),
                DB::raw("SUM(CASE WHEN game_histories.result = 'win' THEN 1 ELSE 0 END) as wins"),
            ])
            ->join('users', 'users.id', '=', 'game_histories.user_id')
            ->where('game_histories.game_id', $game->id)
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('best_score')
            ->orderByDesc('wins')
            ->limit(10)
            ->get()
            ->values()
            ->map(function ($player, $index) {
                return [
                    'rank' => $index + 1,
                    'name' => $player->name,
                    'best_score' => (int) $player->best_score,
                    'plays' => (int) $player->plays,
                    'wins' => (int) $player->wins,
                ];
            });

        return response()->json([
            'game' => [
                'title' => $game->title,
                'slug' => $game->slug,
            ],
            'leaderboard' => $leaderboard,
        ]);
    }

    public function topPlayers()
    {
        $players = GameHistory::query()
            ->select([
                'users.id',
                'users.name',
                DB::raw('COUNT(*) as games_played'),
                DB::raw("SUM(CASE WHEN game_histories.result = 'win' THEN 1 ELSE 0 END) as wins"),
                DB::raw("SUM(CASE WHEN game_histories.result = 'lose' THEN 1 ELSE 0 END) as losses"),
                DB::raw('SUM(game_histories.score) as total_score'),
                DB::raw('MAX(game_histories.score) as best_score'),
            ])
            ->join('users', 'users.id', '=', 'game_histories.user_id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_score')
            ->orderByDesc('wins')
            ->limit(10)
            ->get()
            ->map(function ($player) {
                $gamesPlayed = (int) $player->games_played;
                $wins = (int) $player->wins;

                return [
                    'name' => $player->name,
                    'games_played' => $gamesPlayed,
                    'wins' => $wins,
                    'losses' => (int) $player->losses,
                    'win_rate' => $gamesPlayed > 0 ? round(($wins / $gamesPlayed) * 100, 1) : 0,
                    'total_score' => (int) $player->total_score,
                    'best_score' => (int) $player->best_score,
                ];
            });

        return response()->json(['players' => $players]);
    }
}
