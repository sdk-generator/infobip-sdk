<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappPaymentNotificationResponse;

use \InfobipSDK\Collections\{Strings, WhatsappPaymentTransactionNotificationArray};
use \InfobipSDK\Enums\{PaymentConfirmationContentCurrency, PaymentStatus};
use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    #[Length(min: 0)]
    public Strings $callbackData;

    public PaymentConfirmationContentCurrency $currency;

    #[Length(min: 1)]
    public string $from;

    #[Length(min: 1)]
    public string $paymentId;

    public PaymentStatus $paymentStatus;

    #[Length(min: 1)]
    public string $referenceId;

    #[Range(min: 1)]
    public int $totalAmountOffset;

    #[Range(min: 1)]
    public int $totalAmountValue;

    #[Length(min: 0)]
    public WhatsappPaymentTransactionNotificationArray $transactions;

    #[Length(min: 1)]
    public string $type;
}
