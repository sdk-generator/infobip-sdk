<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ErrorCodeGroup;
use \TypedArray\TypedCollection;

final class AggregateDataFilterErrorGroups extends TypedCollection
{
    protected ErrorCodeGroup $type;
}
