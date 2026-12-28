<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookNotificationType: string
{
    case HIGHBOUNCERATEBLOCKED = 'HIGH_BOUNCE_RATE_BLOCKED';
    case HIGHBOUNCERATEWARNING = 'HIGH_BOUNCE_RATE_WARNING';
}
