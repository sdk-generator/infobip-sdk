<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\WhatsappPaymentNotificationResponse;

enum ContentCurrency: string
{
    case BRL = 'BRL';
    case INR = 'INR';
    case UNKNOWN = 'UNKNOWN';
}
