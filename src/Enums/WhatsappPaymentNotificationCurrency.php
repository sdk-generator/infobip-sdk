<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsappPaymentNotificationCurrency: string
{
    case BRL = 'BRL';
    case INR = 'INR';
    case UNKNOWN = 'UNKNOWN';
}
