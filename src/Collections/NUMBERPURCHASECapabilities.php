<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ResourceNumberCapability;
use \TypedArray\TypedCollection;

final class NUMBERPURCHASECapabilities extends TypedCollection
{
    protected ResourceNumberCapability $type;
}
