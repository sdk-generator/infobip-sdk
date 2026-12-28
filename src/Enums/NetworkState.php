<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NetworkState: string
{
    case ACTIVE = 'ACTIVE';
    case CERTIFICATION = 'CERTIFICATION';
    case NOTREGISTERED = 'NOT_REGISTERED';
    case PENDING = 'PENDING';
}
