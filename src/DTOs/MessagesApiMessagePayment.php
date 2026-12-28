<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Range};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessagePayment extends DTO
{
    #[Discriminator('type', ['APPLE_PAY' => MessagesApiMessageApplePayPaymentConfiguration::class, 'BRAZIL' => MessagesApiMessageBrazilPaymentConfiguration::class, 'BRAZIL_BOLETO' => MessagesApiMessageBrazilBoletoPaymentConfiguration::class, 'BRAZIL_LINK' => MessagesApiMessageBrazilLinkPaymentConfiguration::class, 'BRAZIL_PIX_DC' => MessagesApiMessageBrazilPixDcPaymentConfiguration::class, 'PG_PAYU' => MessagesApiMessagePgPayuPaymentConfiguration::class, 'PG_RAZORPAY' => MessagesApiMessageUpiPgRazorpayPaymentConfiguration::class, 'UPI_INTENT' => MessagesApiMessageUpiIntentPaymentConfiguration::class, 'UPI_PAYU' => MessagesApiMessageUpiPayuPaymentConfiguration::class])]
    public MessagesApiMessageApplePayPaymentConfiguration|MessagesApiMessageBrazilBoletoPaymentConfiguration|MessagesApiMessageBrazilLinkPaymentConfiguration|MessagesApiMessageBrazilPaymentConfiguration|MessagesApiMessageBrazilPixDcPaymentConfiguration|MessagesApiMessagePgPayuPaymentConfiguration|MessagesApiMessageUpiIntentPaymentConfiguration|MessagesApiMessageUpiPayuPaymentConfiguration|MessagesApiMessageUpiPgRazorpayPaymentConfiguration $configuration;

    public MessagesApiMessageDescriptiveDiscountAmount $discount;

    #[Range(min: 0)]
    public float $subtotal;

    public MessagesApiMessageDescriptiveTaxAmount $tax;

    public MessagesApiDescriptiveTotalAmount $total;
}
