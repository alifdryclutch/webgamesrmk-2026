<?php

namespace App\Http\Controllers;

class DiceGameController extends Controller
{
    public function index()
    {
        return view('games.dice');
    }
}