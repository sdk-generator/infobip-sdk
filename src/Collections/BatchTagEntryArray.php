<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchTagEntry;
use \TypedArray\TypedCollection;

final class BatchTagEntryArray extends TypedCollection
{
    protected BatchTagEntry $type;
}
