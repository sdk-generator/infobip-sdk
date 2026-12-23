<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\Direction3;
use \TypedArray\TypedCollection;

final class AggregateDataFilterDirections extends TypedCollection
{
    protected Direction3 $type;
}
