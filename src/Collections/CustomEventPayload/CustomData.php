<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CustomEventPayload;

use \stdClass;
use \TypedArray\TypedMap;

final class CustomData extends TypedMap
{
    protected stdClass $type;
}
