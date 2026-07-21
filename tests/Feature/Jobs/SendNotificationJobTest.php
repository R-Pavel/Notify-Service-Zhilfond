<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Application\Notification\Services\NotificationService;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\ChannelInterface;
use Src\Infrastructure\Notification\Channels\ChannelFactory;
use Src\Infrastructure\Notification\Queue\SendNotificationJob;
use Tests\TestCase;

class SendNotificationJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_sends_notification_and_marks_sent(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->pending()->for($user)->create();

        $channel = $this->createMock(ChannelInterface::class);
        $channel->method('send')->willReturn('ext_123');

        $factory = new ChannelFactory();
        $factory->register($notification->channel->value, $channel);

        $this->app->instance(ChannelFactory::class, $factory);

        $job = new SendNotificationJob($notification->id);
        $job->handle(app(NotificationService::class));

        $this->assertEquals(NotificationStatus::Sent, $notification->fresh()->status);
        $this->assertEquals('ext_123', $notification->fresh()->external_id);
    }

    public function test_job_marks_failed_on_exception(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->pending()->for($user)->create();

        $channel = $this->createMock(ChannelInterface::class);
        $channel->method('send')->willThrowException(new \RuntimeException('Send failed'));

        $factory = new ChannelFactory();
        $factory->register($notification->channel->value, $channel);

        $this->app->instance(ChannelFactory::class, $factory);

        $job = new SendNotificationJob($notification->id);

        try {
            $job->handle(app(NotificationService::class));
        } catch (\Throwable $e) {
            $job->failed($e);
        }

        $this->assertEquals(NotificationStatus::Failed, $notification->fresh()->status);
    }

    public function test_job_skips_already_processed_notification(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->sent()->for($user)->create();

        $job = new SendNotificationJob($notification->id);

        $job->handle(app(NotificationService::class));

        $this->assertEquals(NotificationStatus::Sent, $notification->fresh()->status);
    }

    public function test_job_failed_method_marks_notification(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->pending()->for($user)->create();

        $job = new SendNotificationJob($notification->id);
        $job->failed(new \RuntimeException('Job failed'));

        $this->assertEquals(NotificationStatus::Failed, $notification->fresh()->status);
        $this->assertEquals('Job failed', $notification->fresh()->error_message);
    }

    public function test_job_has_correct_retry_config(): void
    {
        $job = new SendNotificationJob(1);

        $this->assertEquals(5, $job->tries);
        $this->assertEquals([30, 60, 120, 240, 480], $job->backoff);
        $this->assertEquals(60, $job->timeout);
    }
}
