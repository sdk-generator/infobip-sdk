<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\NumberResourceFilter;

use \InfobipSDK\Enums\NumberResourceCapabilityChannelDocs;
use \TypedArray\TypedCollection;

final class Capabilities extends TypedCollection
{
    protected NumberResourceCapabilityChannelDocs $type;
}
