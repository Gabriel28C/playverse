<?php

namespace App\Providers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers());

        Gate::before(function (User $user) {
            return $user->is_admin ? true : null;
        });

        RateLimiter::for('social', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        View::composer('layouts.app', function ($view) {
            if (! Auth::check()) {
                return;
            }

            $user = Auth::user();

            $view->with([
                'navUnreadCount' => $user->unreadAppNotifications()->count(),
                'navMessageCount' => $user->unreadMessagesCount(),
                'navFriendRequestCount' => Friendship::query()
                    ->where('addressee_id', $user->id)
                    ->where('status', 'pending')
                    ->count(),
                'navRecentNotifications' => $user->appNotifications()
                    ->with('actor')
                    ->take(4)
                    ->get(),
            ]);
        });
    }
}
