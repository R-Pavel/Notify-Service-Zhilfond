<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Models\Notification;

interface ChannelInterface
{
    public function send(Notification $notification): ?string;

    public function supports(string $channel): bool;
}
