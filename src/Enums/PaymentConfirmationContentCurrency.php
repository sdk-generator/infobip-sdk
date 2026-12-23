<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PaymentConfirmationContentCurrency: string
{
    case BRL = 'BRL';
    case INR = 'INR';
    case UNKNOWN = 'UNKNOWN';
}
