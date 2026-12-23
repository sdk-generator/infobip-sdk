<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApplePayLineItem;
use \TypedArray\TypedCollection;

final class AppleMfbOutboundPayRequestContentLineItems extends TypedCollection
{
    protected ApplePayLineItem $type;
}
