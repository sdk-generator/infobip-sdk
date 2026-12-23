<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ForwardingInfo;
use \TypedArray\TypedCollection;

final class CallPropertiesForwardedFrom extends TypedCollection
{
    protected ForwardingInfo $type;
}
