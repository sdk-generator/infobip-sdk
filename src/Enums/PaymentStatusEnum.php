<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Status of the payment.
 *
 * Used by:
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.PaymentNotification.PaymentStatus
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.PaymentNotificationResponse.AllOfContent.PaymentStatus
 * - 43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2.PaymentStatus
 */
enum PaymentStatusEnum: string
{
    case CANCELED = 'CANCELED';
    case CAPTURED = 'CAPTURED';
    case FAILED = 'FAILED';
    case NEW_ = 'NEW';
    case PENDING = 'PENDING';
    case UNKNOWN = 'UNKNOWN';
}
