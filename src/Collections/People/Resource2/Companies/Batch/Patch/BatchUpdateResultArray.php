<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Companies\Batch\Patch;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Patch\BatchUpdateResult;
use \TypedArray\TypedCollection;

final class BatchUpdateResultArray extends TypedCollection
{
    protected BatchUpdateResult $type;
}
