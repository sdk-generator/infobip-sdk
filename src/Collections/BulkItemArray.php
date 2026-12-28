<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkItem;
use \TypedArray\TypedCollection;

final class BulkItemArray extends TypedCollection
{
    protected BulkItem $type;
}
