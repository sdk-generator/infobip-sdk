<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookScope: string
{
    case DAILY = 'DAILY';
    case HOURLY = 'HOURLY';
}
