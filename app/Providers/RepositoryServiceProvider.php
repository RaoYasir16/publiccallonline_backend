<?php

namespace App\Providers;

use App\Interfaces\Repositories\IBaseRepository;
use App\Interfaces\Services\IBaseService;
use App\Repositories\BaseRepository;
use App\Services\BaseService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(IBaseRepository::class, BaseRepository::class);
        $this->app->bind(IBaseService::class, BaseService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
