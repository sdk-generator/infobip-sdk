<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsappPaymentNotificationPaymentStatus: string
{
    case CANCELED = 'CANCELED';
    case CAPTURED = 'CAPTURED';
    case FAILED = 'FAILED';
    case NEWModel = 'NEW';
    case PENDING = 'PENDING';
    case UNKNOWN = 'UNKNOWN';
}
