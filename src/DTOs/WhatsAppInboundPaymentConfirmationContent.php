<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{PaymentCurrency, PaymentTransactionStatus, PaymentTransactionType, WhatsAppInboundContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundPaymentConfirmationContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context4 $context;

    public PaymentCurrency $currency;

    public string $paymentId;

    #[Length(min: 1)]
    public string $referenceId;

    public PaymentTransactionStatus $status;

    public PaymentAmount2 $totalAmount;

    #[Length(min: 1)]
    public string $transactionId;

    public PaymentTransactionType $transactionType;
}
