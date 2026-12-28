<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AggregateDataFilter;

use \InfobipSDK\Enums\ErrorCodeGroup;
use \TypedArray\TypedCollection;

final class ErrorGroups extends TypedCollection
{
    protected ErrorCodeGroup $type;
}
