<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Resources\Resource1\Resources\Post\NumberResourceInfo;

use \InfobipSDK\Enums\ResourceCapabilityChannel;
use \TypedArray\TypedCollection;

final class Capabilities extends TypedCollection
{
    protected ResourceCapabilityChannel $type;
}
