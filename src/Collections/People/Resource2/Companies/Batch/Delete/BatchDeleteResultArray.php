<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Companies\Batch\Delete;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Delete\BatchDeleteResult;
use \TypedArray\TypedCollection;

final class BatchDeleteResultArray extends TypedCollection
{
    protected BatchDeleteResult $type;
}
