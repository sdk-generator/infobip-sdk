<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\NumberCapabilityType;
use \TypedArray\TypedCollection;

final class NumberResponseCapabilities extends TypedCollection
{
    protected NumberCapabilityType $type;
}
