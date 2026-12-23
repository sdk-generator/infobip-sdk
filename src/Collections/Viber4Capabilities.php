<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ResourceCapabilityChannel;
use \TypedArray\TypedCollection;

final class Viber4Capabilities extends TypedCollection
{
    protected ResourceCapabilityChannel $type;
}
