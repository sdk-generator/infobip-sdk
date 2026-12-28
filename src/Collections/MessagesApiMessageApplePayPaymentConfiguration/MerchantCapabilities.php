<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiMessageApplePayPaymentConfiguration;

use \InfobipSDK\Enums\MessagesApiMessageApplePayPaymentConfigurationMerchantCapability;
use \TypedArray\TypedCollection;

final class MerchantCapabilities extends TypedCollection
{
    protected MessagesApiMessageApplePayPaymentConfigurationMerchantCapability $type;
}
