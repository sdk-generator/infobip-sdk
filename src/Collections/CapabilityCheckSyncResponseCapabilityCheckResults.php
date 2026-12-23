<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CapabilityCheckSyncResult;
use \TypedArray\TypedCollection;

final class CapabilityCheckSyncResponseCapabilityCheckResults extends TypedCollection
{
    protected CapabilityCheckSyncResult $type;
}
