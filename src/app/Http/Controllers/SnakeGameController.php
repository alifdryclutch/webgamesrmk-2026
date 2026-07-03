<?php

namespace App\Http\Controllers;

class SnakeGameController extends Controller
{
    public function index()
    {
        return view('games.snake');
    }
}
