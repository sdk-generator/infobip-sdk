<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CapabilityCheckRequestState;
use \TypedArray\TypedCollection;

final class CapabilityCheckAsyncResponseCapabilityCheckRequestStates extends TypedCollection
{
    protected CapabilityCheckRequestState $type;
}
