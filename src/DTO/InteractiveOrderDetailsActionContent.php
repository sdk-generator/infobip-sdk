<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{MessagesApiMessageOrderCurrency, MessagesApiMessageOrderType};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderDetailsActionContent extends DTO
{
    #[Required]
    public InteractiveOrderDetailsOrder $order;

    #[Required]
    public MessagesApiMessageOrderCurrency $orderCurrency;

    #[Required]
    public MessagesApiMessageOrderType $orderType;

    #[Discriminator('type', ['BRAZIL' => InteractiveOrderBrazilPaymentDetails::class, 'BRAZIL_BOLETO' => InteractiveOrderBrazilBoletoPaymentDetails::class, 'BRAZIL_LINK' => InteractiveOrderBrazilLinkPaymentDetails::class, 'BRAZIL_PAYMENTS' => InteractiveOrderBrazilPaymentsDetails::class, 'BRAZIL_PIX_DC' => InteractiveOrderBrazilPixDcPaymentDetails::class, 'PG_PAYU' => InteractiveOrderUPIPGPayUPaymentDetails::class, 'PG_RAZORPAY' => InteractiveOrderUPIPGRazorpayPaymentDetails::class, 'UPI_INTENT' => InteractiveOrderUPIIntentPaymentDetails::class, 'UPI_LINK' => InteractiveOrderUPILinkPaymentDetails::class, 'UPI_PAYU' => InteractiveOrderUPIPayUPaymentDetails::class]), Required]
    public InteractiveOrderBrazilBoletoPaymentDetails|InteractiveOrderBrazilLinkPaymentDetails|InteractiveOrderBrazilPaymentDetails|InteractiveOrderBrazilPaymentsDetails|InteractiveOrderBrazilPixDcPaymentDetails|InteractiveOrderUPIIntentPaymentDetails|InteractiveOrderUPILinkPaymentDetails|InteractiveOrderUPIPGPayUPaymentDetails|InteractiveOrderUPIPGRazorpayPaymentDetails|InteractiveOrderUPIPayUPaymentDetails $payment;

    #[Length(min: 1, max: 60)]
    public string $paymentConfiguration;

    #[Required]
    public InteractiveOrderDetailsAmount $totalAmount;
}
