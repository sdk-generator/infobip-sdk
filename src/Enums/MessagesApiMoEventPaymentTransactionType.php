<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMoEventPaymentTransactionType: string
{
    case BR = 'BR';
    case UNKNOWN = 'UNKNOWN';
    case UPI = 'UPI';
}
