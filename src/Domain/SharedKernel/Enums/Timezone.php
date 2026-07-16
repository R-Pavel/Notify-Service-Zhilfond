<?php

declare(strict_types=1);

namespace Src\Domain\SharedKernel\Enums;

enum Timezone: string
{
    case Utc = 'UTC';
    case Moscow = 'Europe/Moscow';
    case NewYork = 'America/New_York';
    case London = 'Europe/London';
    case Tokyo = 'Asia/Tokyo';
}
