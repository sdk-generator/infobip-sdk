<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ColumnInfo;
use \TypedArray\TypedCollection;

final class AggregateDataResponseColumns extends TypedCollection
{
    protected ColumnInfo $type;
}
