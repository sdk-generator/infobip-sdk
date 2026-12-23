<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApplePayShippingMethod;
use \TypedArray\TypedCollection;

final class AppleMfbOutboundPayRequestContentShippingMethods extends TypedCollection
{
    protected ApplePayShippingMethod $type;
}
