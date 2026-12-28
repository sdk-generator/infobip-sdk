<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandRegistrationStatusPublic: string
{
    case ACTIVE = 'ACTIVE';
    case PENDING = 'PENDING';
    case PENDING2FA = 'PENDING_2FA';
    case PENDINGAPPEAL = 'PENDING_APPEAL';
    case REJECTED = 'REJECTED';
    case SUCCESSPENDINGAPPEAL = 'SUCCESS_PENDING_APPEAL';
}
