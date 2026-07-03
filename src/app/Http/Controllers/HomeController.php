<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Redirect to profile if already authenticated
        if (Auth::check()) {
            return redirect()->route('profile.show');
        }

        $games = Game::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('games'));
    }
}

