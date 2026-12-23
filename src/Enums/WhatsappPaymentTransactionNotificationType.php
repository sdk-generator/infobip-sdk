<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsappPaymentTransactionNotificationType: string
{
    case BR = 'BR';
    case UNKNOWN = 'UNKNOWN';
    case UPI = 'UPI';
}
