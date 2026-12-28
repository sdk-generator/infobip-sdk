<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Provisioning\Resource2\SendingStrategies\Get;

use \InfobipSDK\DTOs\Provisioning\Resource2\SendingStrategies\Get\Priority;
use \TypedArray\TypedCollection;

final class PriorityArray extends TypedCollection
{
    protected Priority $type;
}
