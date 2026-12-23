<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Currency, Status6, TransactionType, Type};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentConfirmationContent extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[Required]
    public Currency $currency;

    #[Required, Length(min: 1)]
    public string $paymentId;

    #[Required, Length(min: 1)]
    public string $referenceId;

    #[Required]
    public Status6 $status;

    #[Required]
    public PaymentAmount $totalAmount;

    #[Required, Length(min: 1)]
    public string $transactionId;

    #[Required]
    public TransactionType $transactionType;
}
