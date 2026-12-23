<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsAppSenderStatus: string
{
    case BANNED = 'BANNED';
    case CONNECTED = 'CONNECTED';
    case DELETED = 'DELETED';
    case DISCONNECTED = 'DISCONNECTED';
    case FLAGGED = 'FLAGGED';
    case MIGRATED = 'MIGRATED';
    case PENDING = 'PENDING';
    case RATELIMITED = 'RATE_LIMITED';
    case RESTRICTED = 'RESTRICTED';
    case UNKNOWN = 'UNKNOWN';
    case UNVERIFIED = 'UNVERIFIED';
}
