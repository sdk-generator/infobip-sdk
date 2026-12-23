<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationMerchantCapabilities,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationRequiredBillingFields,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationRequiredShippingFields,
    N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationSupportedNetworks
};
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfiguration extends DTO
{
    #[Pattern('^[A-Z]{3}$')]
    public string $currencyCode;

    #[Pattern('')]
    public string $fallbackUrl;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationMerchantCapabilities $merchantCapabilities;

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

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationRequiredBillingFields $requiredBillingFields;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationRequiredShippingFields $requiredShippingFields;

    #[Pattern('')]
    public string $shippingContactUpdateUrl;

    #[Pattern('')]
    public string $shippingMethodUpdateUrl;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14PaymentConfigurationSupportedNetworks $supportedNetworks;
}
