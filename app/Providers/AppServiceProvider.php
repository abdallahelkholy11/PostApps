<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Maatwebsite\Excel\ExcelServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('Writer_OnlyEdit', function (User $user, Post $post) {
            return $user->id === $post->user_id;
        });

        Paginator::useBootstrapFive();
        ExcelServiceProvider::class;

        $Settings= Setting::first();
        View::share('Settings', $Settings);

    }
}
