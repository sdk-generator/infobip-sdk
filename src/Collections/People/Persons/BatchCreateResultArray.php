<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Persons;

use \InfobipSDK\DTOs\People\Persons\BatchCreateResult;
use \TypedArray\TypedCollection;

final class BatchCreateResultArray extends TypedCollection
{
    protected BatchCreateResult $type;
}
