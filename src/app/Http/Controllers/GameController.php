<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\GameHistory;
use Illuminate\Support\Facades\Auth;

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
}