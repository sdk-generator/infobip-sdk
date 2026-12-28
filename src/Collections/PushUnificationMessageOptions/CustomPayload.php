<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PushUnificationMessageOptions;

use \stdClass;
use \TypedArray\TypedMap;

final class CustomPayload extends TypedMap
{
    protected stdClass $type;
}
