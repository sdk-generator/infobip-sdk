<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IbResourceCapability;
use \TypedArray\TypedCollection;

final class AppleCapabilities extends TypedCollection
{
    protected IbResourceCapability $type;
}
