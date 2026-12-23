<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CallDirection;
use \TypedArray\TypedCollection;

final class BillingUsageDataFilterDirections extends TypedCollection
{
    protected CallDirection $type;
}
