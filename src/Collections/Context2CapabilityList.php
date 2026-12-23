<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Capability;
use \TypedArray\TypedCollection;

final class Context2CapabilityList extends TypedCollection
{
    protected Capability $type;
}
