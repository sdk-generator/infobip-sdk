<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    MessagesApiMessageApplePayPaymentConfigurationMerchantCapabilities,
    MessagesApiMessageApplePayPaymentConfigurationRequiredBillingFields,
    MessagesApiMessageApplePayPaymentConfigurationRequiredShippingFields,
    MessagesApiMessageApplePayPaymentConfigurationSupportedNetworks
};
use \InfobipSDK\Enums\MessagesApiMessagePaymentConfigurationType;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageApplePayPaymentConfiguration extends DTO
{
    #[Required]
    public MessagesApiMessagePaymentConfigurationType $type;

    #[Pattern('^[A-Z]{3}$')]
    public string $currencyCode;

    #[Pattern('')]
    public string $fallbackUrl;

    public MessagesApiMessageApplePayPaymentConfigurationMerchantCapabilities $merchantCapabilities;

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

    public MessagesApiMessageApplePayPaymentConfigurationRequiredBillingFields $requiredBillingFields;

    public MessagesApiMessageApplePayPaymentConfigurationRequiredShippingFields $requiredShippingFields;

    #[Pattern('')]
    public string $shippingContactUpdateUrl;

    #[Pattern('')]
    public string $shippingMethodUpdateUrl;

    public MessagesApiMessageApplePayPaymentConfigurationSupportedNetworks $supportedNetworks;
}
