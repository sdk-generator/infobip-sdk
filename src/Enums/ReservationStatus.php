<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ReservationStatus: string
{
    case BILLINGFAILED = 'BILLING_FAILED';
    case ERROR = 'ERROR';
    case PENDING = 'PENDING';
    case RESERVATIONFAILED = 'RESERVATION_FAILED';
}
