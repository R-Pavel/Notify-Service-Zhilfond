<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Application\Notification\Services\NotificationDispatcherInterface;
use Src\Application\Notification\Services\NotificationDispatcherService;
use Src\Application\Notification\Services\NotificationRetryServiceInterface;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Models\NotificationLog;
use Src\Domain\Notification\Models\NotificationRetry;
use Src\Domain\Notification\Repositories\NotificationLogRepositoryInterface;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;
use Src\Domain\Notification\Repositories\NotificationRetryRepositoryInterface;
use Src\Infrastructure\Notification\Channels\ChannelFactory;
use Src\Infrastructure\Notification\Channels\Email\EmailChannel;
use Src\Infrastructure\Notification\Channels\NotificationChannelInterface;
use Src\Infrastructure\Notification\Channels\Push\PushChannel;
use Src\Infrastructure\Notification\Channels\Sms\SmsChannel;
use Src\Infrastructure\Notification\Persistence\EloquentNotificationLogRepository;
use Src\Infrastructure\Notification\Persistence\EloquentNotificationRepository;
use Src\Infrastructure\Notification\Persistence\EloquentNotificationRetryRepository;
use Src\Infrastructure\Notification\Retry\NotificationRetryService;

class NotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerRepositories();
        $this->registerChannels();
        $this->registerServices();
    }

    public function boot(): void
    {
        //
    }

    private function registerRepositories(): void
    {
        $this->app->bind(NotificationRepositoryInterface::class, function () {
            return new EloquentNotificationRepository(new Notification());
        });

        $this->app->bind(NotificationLogRepositoryInterface::class, function () {
            return new EloquentNotificationLogRepository(new NotificationLog());
        });

        $this->app->bind(NotificationRetryRepositoryInterface::class, function () {
            return new EloquentNotificationRetryRepository(new NotificationRetry());
        });
    }

    private function registerChannels(): void
    {
        $this->app->bind(EmailChannel::class, function ($app) {
            return new EmailChannel($app['mailer']);
        });

        $this->app->bind(SmsChannel::class, function ($app) {
            return new SmsChannel($app[SmsChannel::class]);
        });

        $this->app->bind(PushChannel::class, function ($app) {
            return new PushChannel($app[PushChannel::class]);
        });

        $this->app->bind(ChannelFactory::class, function ($app) {
            return new ChannelFactory([
                $app->make(EmailChannel::class),
                $app->make(SmsChannel::class),
                $app->make(PushChannel::class),
            ]);
        });
    }

    private function registerServices(): void
    {
        $this->app->bind(NotificationDispatcherInterface::class, function ($app) {
            return new NotificationDispatcherService(
                $app->make(NotificationRepositoryInterface::class),
            );
        });

        $this->app->bind(NotificationRetryServiceInterface::class, function ($app) {
            return new NotificationRetryService(
                $app->make(NotificationRepositoryInterface::class),
                $app->make(NotificationRetryRepositoryInterface::class),
            );
        });

        $this->app->bind(NotificationRetryService::class, function ($app) {
            return new NotificationRetryService(
                $app->make(NotificationRepositoryInterface::class),
                $app->make(NotificationRetryRepositoryInterface::class),
            );
        });
    }
}
