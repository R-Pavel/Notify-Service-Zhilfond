<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use Src\Domain\Notification\Enums\NotificationStatus;
use Tests\TestCase;

class NotificationStatusTest extends TestCase
{
    public function test_pending_is_active(): void
    {
        $this->assertTrue(NotificationStatus::Pending->isActive());
    }

    public function test_sent_is_not_active(): void
    {
        $this->assertFalse(NotificationStatus::Sent->isActive());
    }

    public function test_failed_is_not_active(): void
    {
        $this->assertFalse(NotificationStatus::Failed->isActive());
    }

    public function test_sent_is_terminal(): void
    {
        $this->assertTrue(NotificationStatus::Sent->isTerminal());
    }

    public function test_failed_is_terminal(): void
    {
        $this->assertTrue(NotificationStatus::Failed->isTerminal());
    }

    public function test_pending_is_not_terminal(): void
    {
        $this->assertFalse(NotificationStatus::Pending->isTerminal());
    }

    public function test_failed_can_retry(): void
    {
        $this->assertTrue(NotificationStatus::Failed->canRetry());
    }

    public function test_pending_cannot_retry(): void
    {
        $this->assertFalse(NotificationStatus::Pending->canRetry());
    }

    public function test_sent_cannot_retry(): void
    {
        $this->assertFalse(NotificationStatus::Sent->canRetry());
    }

    public function test_label_returns_human_readable_string(): void
    {
        $this->assertEquals('Pending', NotificationStatus::Pending->label());
        $this->assertEquals('Sent', NotificationStatus::Sent->label());
        $this->assertEquals('Failed', NotificationStatus::Failed->label());
    }
}
