<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicHiyaReputationAvailability: string
{
    case AVAILABLE = 'AVAILABLE';
    case NOTFOUND = 'NOT_FOUND';
    case UNAVAILABLE = 'UNAVAILABLE';
    case UNKNOWN = 'UNKNOWN';
}
