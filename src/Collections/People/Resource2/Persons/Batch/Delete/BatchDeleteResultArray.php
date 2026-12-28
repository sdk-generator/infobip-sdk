<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Persons\Batch\Delete;

use \InfobipSDK\DTOs\People\Resource2\Persons\Batch\Delete\BatchDeleteResult;
use \TypedArray\TypedCollection;

final class BatchDeleteResultArray extends TypedCollection
{
    protected BatchDeleteResult $type;
}
