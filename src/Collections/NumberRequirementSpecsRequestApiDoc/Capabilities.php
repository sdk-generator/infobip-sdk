<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberRequirementSpecsRequestApiDoc;

use \InfobipSDK\Enums\ResourceNumberCapability;
use \TypedArray\TypedCollection;

final class Capabilities extends TypedCollection
{
    protected ResourceNumberCapability $type;
}
