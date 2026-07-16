<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Notification\Services\NotificationDispatcherInterface;
use Src\Application\Notification\Services\NotificationDispatcherService;
use Src\Application\Notification\Services\NotificationService;
use Src\Infrastructure\Notification\Channels\ChannelFactory;
use Src\Infrastructure\Notification\Channels\EmailChannel;
use Src\Infrastructure\Notification\Channels\TelegramChannel;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ChannelFactory::class, function ($app) {
            $factory = new ChannelFactory();

            $factory->register('email', new EmailChannel($app['mailer']));
            $factory->register('telegram', new TelegramChannel(
                botToken: config('services.telegram.bot_token', ''),
            ));

            return $factory;
        });

        $this->app->bind(NotificationService::class);
        $this->app->bind(NotificationDispatcherInterface::class, NotificationDispatcherService::class);
    }

    public function boot(): void
    {
        //
    }
}
