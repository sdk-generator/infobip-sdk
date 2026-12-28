<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Companies;

use \InfobipSDK\DTOs\People\Companies\BatchDeleteEntry;
use \TypedArray\TypedCollection;

final class BatchDeleteEntryArray extends TypedCollection
{
    protected BatchDeleteEntry $type;
}
