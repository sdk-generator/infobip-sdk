<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Collections\N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPaymentTransactions;
use \InfobipSDK\Enums\{
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentStatus
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPayment extends DTO
{
    public stdClass $callbackData;

    #[Required]
    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency $currency;

    public string $paymentId;

    #[Required]
    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentStatus $paymentStatus;

    #[Required]
    public string $referenceId;

    #[Required, Format('int32')]
    public int $totalAmountOffset;

    #[Required, Format('int32')]
    public int $totalAmountValue;

    #[Required]
    public N3c57fc8acf96933d1896c672a41450fccb946974464fd5e3ce94ed2b207c06afPaymentTransactions $transactions;
}
