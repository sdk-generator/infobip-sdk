<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookBrandRegistrationStatus: string
{
    case FAILURE = 'FAILURE';
    case PENDING = 'PENDING';
    case PENDING2FA = 'PENDING_2FA';
    case PENDINGAPPEAL = 'PENDING_APPEAL';
    case SUCCESS = 'SUCCESS';
    case SUCCESSPENDINGAPPEAL = 'SUCCESS_PENDING_APPEAL';
}
