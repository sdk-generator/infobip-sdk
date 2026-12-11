<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Currency of the payment.
 *
 * Used by:
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.PaymentConfirmationContent.Currency
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.PaymentNotification.Currency
 * - 0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99.PaymentNotificationResponse.AllOfContent.Currency
 * - 43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2.PaymentCurrency
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiMoEventPaymentCurrency
 * - f30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2.PaymentCurrency
 */
enum PaymentCurrencyEnum: string
{
    case BRL = 'BRL';
    case INR = 'INR';
    case UNKNOWN = 'UNKNOWN';
}
