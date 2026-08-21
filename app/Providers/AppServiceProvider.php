<?php

namespace App\Providers;

use App\Models\ReferralDocument;
use App\Models\WardTransfer;
use App\Policies\TransferPolicy;
use App\Support\Navigation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function ($user, string $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('Super Admin') ? true : null;
        });

        Gate::policy(WardTransfer::class, TransferPolicy::class);

        Route::bind('transfer', fn (string $value) => WardTransfer::query()->findOrFail($value));
        Route::bind('document', fn (string $value) => ReferralDocument::query()->findOrFail($value));

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();

            $view->with('navigation', Navigation::for($user));
            $view->with('unreadNotificationCount', $user?->unreadNotifications()->count() ?? 0);
        });
    }
}
