<?php

namespace App\Providers;

use App\Domain\Polls\Contracts\PollCodeGeneratorInterface;
use App\Domain\Polls\Contracts\PollRepositoryInterface;
use App\Domain\Polls\Contracts\VoteRepositoryInterface;
use App\Domain\Polls\Services\RandomPollCodeGenerator;
use App\Infrastructure\Persistence\Polls\EloquentPollRepository;
use App\Infrastructure\Persistence\Polls\EloquentVoteRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PollRepositoryInterface::class, EloquentPollRepository::class);
        $this->app->bind(VoteRepositoryInterface::class, EloquentVoteRepository::class);
        $this->app->bind(PollCodeGeneratorInterface::class, RandomPollCodeGenerator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
