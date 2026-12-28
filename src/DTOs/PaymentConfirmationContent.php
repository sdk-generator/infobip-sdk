<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\InboundMessage\{Context, Identity, Referral};
use \InfobipSDK\DTOs\PaymentConfirmationContent\PaymentAmount;
use \InfobipSDK\Enums\{
    PaymentConfirmationContentCurrency, PaymentConfirmationContentStatus, PaymentConfirmationContentTransactionType
};
use \InfobipSDK\Enums\InboundMessage\Type;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentConfirmationContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required]
    public PaymentConfirmationContentCurrency $currency;

    #[Required, Length(min: 1)]
    public string $paymentId;

    #[Required, Length(min: 1)]
    public string $referenceId;

    #[Required]
    public PaymentConfirmationContentStatus $status;

    #[Required]
    public PaymentAmount $totalAmount;

    #[Required, Length(min: 1)]
    public string $transactionId;

    #[Required]
    public PaymentConfirmationContentTransactionType $transactionType;
}
