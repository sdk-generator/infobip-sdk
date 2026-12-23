<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ColumnInfo;
use \TypedArray\TypedCollection;

final class AggregateDataResponseColumns extends TypedCollection
{
    protected ColumnInfo $type;
}
