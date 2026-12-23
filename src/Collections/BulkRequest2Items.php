<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BulkItem;
use \TypedArray\TypedCollection;

final class BulkRequest2Items extends TypedCollection
{
    protected BulkItem $type;
}
