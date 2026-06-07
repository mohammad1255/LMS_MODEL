<?php

namespace App\Providers;

use App\Models\Like;
use App\Models\News;
use App\Models\Task;
use App\Models\NewsReaction;
use App\Observers\LikeObserver;
use App\Observers\NewsObserver;
use App\Observers\TaskObserver;
use App\Observers\NewsReactionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        News::observe(NewsObserver::class);
        Like::observe(LikeObserver::class);
        NewsReaction::observe(NewsReactionObserver::class);
    }

    protected $policies = [
        Task::class => \App\Policies\TaskPolicy::class,
    ];
}