<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageOrderStatusOrderStatus;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateOrderStatusActionContent extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 0, max: 120)]
    public string $description;

    #[Discriminator('type', ['BRAZIL' => InteractiveOrderBrazilPaymentStatus::class, 'BRAZIL_BOLETO' => InteractiveOrderBrazilBoletoPaymentStatus::class, 'BRAZIL_LINK' => InteractiveOrderBrazilLinkPaymentStatus::class, 'BRAZIL_PIX_DC' => InteractiveOrderBrazilPixDcPaymentStatus::class, 'PG_PAYU' => InteractiveOrderUPIPGPayUPaymentStatus::class, 'PG_RAZORPAY' => InteractiveOrderUPIPGRazorpayPaymentStatus::class, 'UPI_INTENT' => InteractiveOrderUPIIntentPaymentStatus::class, 'UPI_LINK' => InteractiveOrderUPILinkPaymentStatus::class, 'UPI_PAYU' => InteractiveOrderUPIPayUPaymentStatus::class])]
    public InteractiveOrderBrazilBoletoPaymentStatus|InteractiveOrderBrazilLinkPaymentStatus|InteractiveOrderBrazilPaymentStatus|InteractiveOrderBrazilPixDcPaymentStatus|InteractiveOrderUPIIntentPaymentStatus|InteractiveOrderUPILinkPaymentStatus|InteractiveOrderUPIPGPayUPaymentStatus|InteractiveOrderUPIPGRazorpayPaymentStatus|InteractiveOrderUPIPayUPaymentStatus $payment;

    public MessagesApiMessageOrderStatusOrderStatus $status;
}
