<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AppleResourceInfo;

use \InfobipSDK\Enums\ResourceCapabilityChannel;
use \TypedArray\TypedCollection;

final class Capabilities extends TypedCollection
{
    protected ResourceCapabilityChannel $type;
}
