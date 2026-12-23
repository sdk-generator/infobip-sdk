<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMoEventPaymentCurrency: string
{
    case BRL = 'BRL';
    case INR = 'INR';
    case UNKNOWN = 'UNKNOWN';
}
