<?php

namespace App\Providers;

use App\Policies\ActivityPolicy;
use Filament\Actions\MountableAction;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use App\Models\GameHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Spatie\Activitylog\Models\Activity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Activity::class, ActivityPolicy::class);
        Page::formActionsAlignment(Alignment::Right);
        Notifications::alignment(Alignment::End);
        Notifications::verticalAlignment(VerticalAlignment::End);
        Page::$reportValidationErrorUsing = function (ValidationException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();
        };
        MountableAction::configureUsing(function (MountableAction $action) {
            $action->modalFooterActionsAlignment(Alignment::Right);
        });

        View::composer(['home', 'games.index', 'welcome'], function ($view) {
            $globalTopPlayers = GameHistory::query()
                ->select([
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
                ->limit(5)
                ->get()
                ->map(function ($player) {
                    $gamesPlayed = (int) $player->games_played;
                    $wins = (int) $player->wins;

                    $player->win_rate = $gamesPlayed > 0 ? round(($wins / $gamesPlayed) * 100) : 0;

                    return $player;
                });

            $view->with('globalTopPlayers', $globalTopPlayers);
        });
    }
}
