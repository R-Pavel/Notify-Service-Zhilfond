<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels\Sms;

interface SmsGatewayInterface
{
    public function send(string $to, string $message): void;
}
