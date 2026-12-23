<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicHiyaFlagStatus: string
{
    case FLAGGED = 'FLAGGED';
    case MIXEDHIGH = 'MIXED_HIGH';
    case MIXEDLOW = 'MIXED_LOW';
    case UNFLAGGED = 'UNFLAGGED';
    case UNKNOWN = 'UNKNOWN';
}
