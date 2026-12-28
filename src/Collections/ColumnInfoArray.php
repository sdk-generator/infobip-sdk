<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ColumnInfo;
use \TypedArray\TypedCollection;

final class ColumnInfoArray extends TypedCollection
{
    protected ColumnInfo $type;
}
