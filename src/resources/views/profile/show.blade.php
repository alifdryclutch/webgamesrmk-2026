<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Section -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg mb-6 overflow-hidden border border-transparent dark:border-gray-700">
                <div class="px-4 py-6 sm:px-6">
                    <div class="flex items-start gap-4">
                        <!-- Avatar -->
                        <div class="flex-shrink-0">
                            @if($user->avatar_url)
                                <img src="{{ asset('storage/' . $user->avatar_url) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover border-2 border-indigo-500" style="max-width:160px;max-height:160px;object-fit:cover;">
                            @else
                                <div class="h-16 w-16 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white text-xl font-bold border-2 border-indigo-500" style="max-width:160px;max-height:160px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- User Info -->
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $user->email }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Member sejak {{ $user->created_at->format('d M Y') }}</p>
                            
                            <!-- Action Buttons -->
                            <div class="flex gap-3 mt-4">
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                    Edit Profile
                                </a>
                                <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                                    Main Game
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Row -->
            <div class="flex gap-3 mb-6 overflow-x-auto px-1">
                <div class="min-w-[220px] flex-shrink-0 bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-transparent dark:border-gray-700">
                    <div class="px-4 py-4 sm:p-5">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['games_played'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Games Played</div>
                        </div>
                    </div>
                </div>
                <div class="min-w-[220px] flex-shrink-0 bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-transparent dark:border-gray-700">
                    <div class="px-4 py-4 sm:p-5">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['wins'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Wins</div>
                        </div>
                    </div>
                </div>
                <div class="min-w-[220px] flex-shrink-0 bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-transparent dark:border-gray-700">
                    <div class="px-4 py-4 sm:p-5">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['losses'] ?? 0 }}</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Losses</div>
                        </div>
                    </div>
                </div>
                <div class="min-w-[220px] flex-shrink-0 bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg border border-transparent dark:border-gray-700">
                    <div class="px-4 py-4 sm:p-5">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ $stats['win_rate'] ?? 0 }}%</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">Win Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
