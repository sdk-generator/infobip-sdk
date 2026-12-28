<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\WhatsAppData;

enum TimeUnit: string
{
    case DAYS = 'DAYS';
    case HOURS = 'HOURS';
    case MICROSECONDS = 'MICROSECONDS';
    case MILLISECONDS = 'MILLISECONDS';
    case MINUTES = 'MINUTES';
    case NANOSECONDS = 'NANOSECONDS';
    case SECONDS = 'SECONDS';
}
