<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IbResourceCapability;
use \TypedArray\TypedCollection;

final class IbResourceCapabilityArray extends TypedCollection
{
    protected IbResourceCapability $type;
}
