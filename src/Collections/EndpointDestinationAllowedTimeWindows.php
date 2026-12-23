<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AllowedTimeWindow;
use \TypedArray\TypedCollection;

final class EndpointDestinationAllowedTimeWindows extends TypedCollection
{
    protected AllowedTimeWindow $type;
}
