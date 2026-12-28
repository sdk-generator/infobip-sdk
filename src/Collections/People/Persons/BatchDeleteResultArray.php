<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Persons;

use \InfobipSDK\DTOs\People\Persons\BatchDeleteResult;
use \TypedArray\TypedCollection;

final class BatchDeleteResultArray extends TypedCollection
{
    protected BatchDeleteResult $type;
}
