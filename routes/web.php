<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BucketItemController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CompletionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\PublicListController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : Inertia::render('Landing');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('items', BucketItemController::class);

    Route::post('items/{item}/complete', [CompletionController::class, 'store'])->name('items.complete.store');
    Route::delete('items/{item}/complete', [CompletionController::class, 'destroy'])->name('items.complete.destroy');

    Route::post('items/{item}/milestones', [MilestoneController::class, 'store'])->name('items.milestones.store');
    Route::patch('milestones/{milestone}', [MilestoneController::class, 'update'])->name('milestones.update');
    Route::delete('milestones/{milestone}', [MilestoneController::class, 'destroy'])->name('milestones.destroy');

    Route::patch('items/{item}/budget', [BudgetController::class, 'update'])->name('items.budget.update');

    Route::get('memories', [MemoryController::class, 'index'])->name('memories.index');

    Route::get('discover', [DiscoverController::class, 'index'])->name('discover.index');
    Route::post('discover/{discoverItem}', [DiscoverController::class, 'store'])->name('discover.store');

    Route::get('friends', [FriendsController::class, 'index'])->name('friends.index');
    Route::post('users/{user:username}/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('users/{user:username}/follow', [FollowController::class, 'destroy'])->name('follow.destroy');
    Route::get('u/{user:username}', [UserProfileController::class, 'show'])->name('users.show');

    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::patch('settings/theme', [ThemeController::class, 'update'])->name('settings.theme.update');
});

Route::get('/@{user:username}', [PublicListController::class, 'show'])
    ->where('user', '[a-z0-9_-]+')
    ->name('public.show');
