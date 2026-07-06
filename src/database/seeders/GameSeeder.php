<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'title' => 'Dice Game',
                'slug' => 'dice-game',
                'game_url' => '/games/dice',
                'description' => 'Roll the dice and test your luck in a fast and fun challenge.',
                'thumbnail' => 'https://images.example.com/dice-game.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Tic Tac Toe',
                'slug' => 'tic-tac-toe',
                'game_url' => '/games/tic-tac-toe',
                'description' => 'Play the classic Tic Tac Toe game and try to beat the computer or a friend.',
                'thumbnail' => 'https://images.example.com/tic-tac-toe.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Snake',
                'slug' => 'snake',
                'game_url' => '/games/snake',
                'description' => 'Guide the snake, eat the food, and grow longer without hitting the walls.',
                'thumbnail' => 'https://images.example.com/snake.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Memory Card',
                'slug' => 'memory-card',
                'game_url' => '/games/memory-card',
                'description' => 'Flip cards and match pairs to test your memory and concentration skills.',
                'thumbnail' => 'https://images.example.com/memory-card.jpg',
                'is_active' => true,
            ],
            [
                'title' => '2048',
                'slug' => '2048',
                'description' => 'Combine tiles to reach 2048 in this strategic number puzzle game.',
                'thumbnail' => 'https://images.example.com/2048.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate([
                'slug' => $game['slug'],
            ], $game);
        }
    }
}
