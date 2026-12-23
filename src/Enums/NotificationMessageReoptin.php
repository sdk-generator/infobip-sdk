<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NotificationMessageReoptin: string
{
    case DISABLED = 'DISABLED';
    case ENABLED = 'ENABLED';
    case UNKNOWN = 'UNKNOWN';
}
