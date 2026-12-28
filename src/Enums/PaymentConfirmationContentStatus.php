<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PaymentConfirmationContentStatus: string
{
    case CANCELED = 'CANCELED';
    case FAILED = 'FAILED';
    case PENDING = 'PENDING';
    case SUCCESS = 'SUCCESS';
    case UNKNOWN = 'UNKNOWN';
}
