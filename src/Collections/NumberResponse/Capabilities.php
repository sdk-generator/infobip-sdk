<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberResponse;

use \InfobipSDK\Enums\NumberCapabilityType;
use \TypedArray\TypedCollection;

final class Capabilities extends TypedCollection
{
    protected NumberCapabilityType $type;
}
