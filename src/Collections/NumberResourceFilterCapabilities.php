<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\NumberResourceCapabilityChannelDocs;
use \TypedArray\TypedCollection;

final class NumberResourceFilterCapabilities extends TypedCollection
{
    protected NumberResourceCapabilityChannelDocs $type;
}
