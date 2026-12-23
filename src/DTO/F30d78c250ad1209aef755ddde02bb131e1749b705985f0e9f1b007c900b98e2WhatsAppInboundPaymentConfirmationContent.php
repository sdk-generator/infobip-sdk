<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus,
    N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundPaymentConfirmationContent extends DTO
{
    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType $type;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Context $context;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentCurrency $currency;

    public string $paymentId;

    #[Length(min: 1)]
    public string $referenceId;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionStatus $status;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2PaymentAmount $totalAmount;

    #[Length(min: 1)]
    public string $transactionId;

    public N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2PaymentTransactionType $transactionType;
}
