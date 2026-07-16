<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Notification\Services\NotificationDispatcherInterface;
use Src\Application\Notification\Services\NotificationDispatcherService;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(NotificationDispatcherInterface::class, NotificationDispatcherService::class);
    }

    public function boot(): void
    {
        //
    }
}
