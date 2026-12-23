<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99PaymentNotificationTransactions, Strings
};
use \InfobipSDK\Enums\{
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentStatus
};
use \SDKRuntime\Attributes\{Items, Length, Range};
use \SDKRuntime\Models\DTO;

final class N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99PaymentNotificationResponseContent extends DTO
{
    #[Items(min: 0)]
    public Strings $callbackData;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency $currency;

    #[Length(min: 1)]
    public string $from;

    #[Length(min: 1)]
    public string $paymentId;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentStatus $paymentStatus;

    #[Length(min: 1)]
    public string $referenceId;

    #[Range(min: 1)]
    public int $totalAmountOffset;

    #[Range(min: 1)]
    public int $totalAmountValue;

    #[Items(min: 0)]
    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99PaymentNotificationTransactions $transactions;

    #[Length(min: 1)]
    public string $type;
}
