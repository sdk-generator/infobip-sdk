<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchOperationError;
use \TypedArray\TypedCollection;

final class BatchDeleteResult2Errors extends TypedCollection
{
    protected BatchOperationError $type;
}
