<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{PaymentCurrency, PaymentTransactionStatus, PaymentTransactionType, Type};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentConfirmationContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required]
    public PaymentCurrency $currency;

    #[Required, Length(min: 1)]
    public string $paymentId;

    #[Required, Length(min: 1)]
    public string $referenceId;

    #[Required]
    public PaymentTransactionStatus $status;

    #[Required]
    public PaymentAmount $totalAmount;

    #[Required, Length(min: 1)]
    public string $transactionId;

    #[Required]
    public PaymentTransactionType $transactionType;
}
