<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Persons;

use \InfobipSDK\DTOs\People\Persons\BatchDeleteEntry;
use \TypedArray\TypedCollection;

final class BatchDeleteEntryArray extends TypedCollection
{
    protected BatchDeleteEntry $type;
}
