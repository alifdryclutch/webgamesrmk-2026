<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class DashboardController extends Controller
{
     public function index()
    {
        $games = Game::where('is_active', true)->get();

        return view('dashboard', compact('games'));
    }
}
