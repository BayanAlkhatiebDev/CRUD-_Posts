<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use App\Policies\PostPloicy;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Post::class => PostPloicy::class
    ];
    public function register(): void
    {

    }
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
