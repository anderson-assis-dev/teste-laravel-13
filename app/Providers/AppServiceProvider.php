<?php

namespace App\Providers;

use App\Repositories\ClienteRepository;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use App\Services\ClienteService;
use App\Services\Contracts\ClienteServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClienteRepositoryInterface::class, ClienteRepository::class);
        $this->app->bind(ClienteServiceInterface::class, ClienteService::class);
    }

    public function boot(): void
    {
        // Bootstrapping handled by framework defaults
    }
}
