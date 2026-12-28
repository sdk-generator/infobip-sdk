<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\PaymentTransactionArray;
use \InfobipSDK\Enums\{PaymentCurrency, PaymentStatus};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Payment extends DTO
{
    public stdClass $callbackData;

    #[Required]
    public PaymentCurrency $currency;

    public string $paymentId;

    #[Required]
    public PaymentStatus $paymentStatus;

    #[Required]
    public string $referenceId;

    #[Required, Format('int32')]
    public int $totalAmountOffset;

    #[Required, Format('int32')]
    public int $totalAmountValue;

    #[Required]
    public PaymentTransactionArray $transactions;
}
