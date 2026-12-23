<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    PaymentConfigurationMerchantCapabilities, PaymentConfigurationRequiredBillingFields,
    PaymentConfigurationRequiredShippingFields, PaymentConfigurationSupportedNetworks
};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class PaymentConfiguration extends DTO
{
    #[Pattern('^[A-Z]{3}$')]
    public string $currencyCode;

    #[Pattern('')]
    public string $fallbackUrl;

    public PaymentConfigurationMerchantCapabilities $merchantCapabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $merchantCountryCode;

    public string $merchantDisplayName;

    public string $merchantDomain;

    #[Pattern('')]
    public string $merchantPaymentGatewayUrl;

    #[Pattern('')]
    public string $orderTrackingUrl;

    #[Pattern('')]
    public string $paymentMethodUpdateUrl;

    public PaymentConfigurationRequiredBillingFields $requiredBillingFields;

    public PaymentConfigurationRequiredShippingFields $requiredShippingFields;

    #[Pattern('')]
    public string $shippingContactUpdateUrl;

    #[Pattern('')]
    public string $shippingMethodUpdateUrl;

    public PaymentConfigurationSupportedNetworks $supportedNetworks;
}
