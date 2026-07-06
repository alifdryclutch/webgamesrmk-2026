<?php

namespace App\Http\Controllers;

class MemoryCardGameController extends Controller
{
    public function index()
    {
        return view('games.memory-card');
    }
}
