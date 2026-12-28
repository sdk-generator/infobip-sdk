<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Persons;

use \InfobipSDK\DTOs\People\Persons\BatchUpdateResult;
use \TypedArray\TypedCollection;

final class BatchUpdateResultArray extends TypedCollection
{
    protected BatchUpdateResult $type;
}
