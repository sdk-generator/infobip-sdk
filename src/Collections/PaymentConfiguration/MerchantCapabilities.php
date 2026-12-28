<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PaymentConfiguration;

use \InfobipSDK\Enums\MerchantCapability;
use \TypedArray\TypedCollection;

final class MerchantCapabilities extends TypedCollection
{
    protected MerchantCapability $type;
}
