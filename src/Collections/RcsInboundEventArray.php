<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsInboundEvent;
use \TypedArray\TypedCollection;

final class RcsInboundEventArray extends TypedCollection
{
    protected RcsInboundEvent $type;
}
