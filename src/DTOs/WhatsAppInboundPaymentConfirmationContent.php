<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsAppInboundAudioContent\Context;
use \InfobipSDK\DTOs\WhatsAppInboundPaymentConfirmationContent\PaymentAmount;
use \InfobipSDK\Enums\{PaymentCurrency, PaymentTransactionStatus, PaymentTransactionType, WhatsAppInboundContentType};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WhatsAppInboundPaymentConfirmationContent extends DTO
{
    #[Required]
    public WhatsAppInboundContentType $type;

    public Context $context;

    #[Required]
    public PaymentCurrency $currency;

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
