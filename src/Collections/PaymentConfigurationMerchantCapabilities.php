<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MerchantCapability;
use \TypedArray\TypedCollection;

final class PaymentConfigurationMerchantCapabilities extends TypedCollection
{
    protected MerchantCapability $type;
}
