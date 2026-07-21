<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use Src\Domain\Notification\Enums\NotificationChannel;
use Tests\TestCase;

class NotificationChannelTest extends TestCase
{
    public function test_email_value_is_string(): void
    {
        $this->assertEquals('email', NotificationChannel::Email->value);
    }

    public function test_telegram_value_is_string(): void
    {
        $this->assertEquals('telegram', NotificationChannel::Telegram->value);
    }

    public function test_label_returns_human_readable_string(): void
    {
        $this->assertEquals('Email', NotificationChannel::Email->label());
        $this->assertEquals('Telegram', NotificationChannel::Telegram->label());
    }

    public function test_from_creates_enum_from_string(): void
    {
        $this->assertEquals(NotificationChannel::Email, NotificationChannel::from('email'));
        $this->assertEquals(NotificationChannel::Telegram, NotificationChannel::from('telegram'));
    }
}
