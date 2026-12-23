<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MessagesApiMessageApplePayPaymentConfigurationMerchantCapability;
use \TypedArray\TypedCollection;

final class PaymentConfigurationMerchantCapabilities extends TypedCollection
{
    protected MessagesApiMessageApplePayPaymentConfigurationMerchantCapability $type;
}
