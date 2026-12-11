<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the number reservation.
 *
 * Used by:
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.ReservationStatus
 */
enum ReservationStatusEnum: string
{
    case BILLINGFAILED = 'BILLING_FAILED';
    case ERROR = 'ERROR';
    case PENDING = 'PENDING';
    case RESERVATIONFAILED = 'RESERVATION_FAILED';
}
