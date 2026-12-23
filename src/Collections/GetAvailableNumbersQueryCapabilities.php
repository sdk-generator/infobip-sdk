<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\NumberCapabilityType;
use \TypedArray\TypedCollection;

final class GetAvailableNumbersQueryCapabilities extends TypedCollection
{
    protected NumberCapabilityType $type;
}
