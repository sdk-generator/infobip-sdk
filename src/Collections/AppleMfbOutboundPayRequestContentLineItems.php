<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApplePayLineItem;
use \TypedArray\TypedCollection;

final class AppleMfbOutboundPayRequestContentLineItems extends TypedCollection
{
    protected ApplePayLineItem $type;
}
