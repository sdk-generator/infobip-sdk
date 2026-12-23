<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TableRowItem;
use \TypedArray\TypedCollection;

final class TableRows extends TypedCollection
{
    protected TableRowItem $type;
}
