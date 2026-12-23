<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ResourceCapabilityChannel;
use \TypedArray\TypedCollection;

final class Alphanumeric2Capabilities extends TypedCollection
{
    protected ResourceCapabilityChannel $type;
}
