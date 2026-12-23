<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandAuthenticationStatus: string
{
    case ACTIVE = 'ACTIVE';
    case EXPIRED = 'EXPIRED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
}
