<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicHiyaBusinessStatus: string
{
    case ERRORDUNSMISMATCH = 'ERROR_DUNS_MISMATCH';
    case PENDING = 'PENDING';
    case REGISTERED = 'REGISTERED';
    case UNKNOWN = 'UNKNOWN';
}
