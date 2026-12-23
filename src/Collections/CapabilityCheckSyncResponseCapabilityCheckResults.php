<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CapabilityCheckSyncResult;
use \TypedArray\TypedCollection;

final class CapabilityCheckSyncResponseCapabilityCheckResults extends TypedCollection
{
    protected CapabilityCheckSyncResult $type;
}
