<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Companies\Batch\Delete;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete\BatchDeleteEntry;
use \TypedArray\TypedCollection;

final class BatchDeleteEntryArray extends TypedCollection
{
    protected BatchDeleteEntry $type;
}
