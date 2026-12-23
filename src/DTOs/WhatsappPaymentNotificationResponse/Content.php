<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsappPaymentNotificationResponse;

use \InfobipSDK\Collections\{Strings, WhatsappPaymentNotificationTransactions};
use \InfobipSDK\Enums\WhatsappPaymentNotificationResponse\{ContentCurrency, ContentPaymentStatus};
use \SDKRuntime\Attributes\{Items, Length, Range};
use \SDKRuntime\Models\DTO;

final class Content extends DTO
{
    #[Items(min: 0)]
    public Strings $callbackData;

    public ContentCurrency $currency;

    #[Length(min: 1)]
    public string $from;

    #[Length(min: 1)]
    public string $paymentId;

    public ContentPaymentStatus $paymentStatus;

    #[Length(min: 1)]
    public string $referenceId;

    #[Range(min: 1)]
    public int $totalAmountOffset;

    #[Range(min: 1)]
    public int $totalAmountValue;

    #[Items(min: 0)]
    public WhatsappPaymentNotificationTransactions $transactions;

    #[Length(min: 1)]
    public string $type;
}
