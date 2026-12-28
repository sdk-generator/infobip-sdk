<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchOperationError;
use \TypedArray\TypedCollection;

final class BatchOperationErrorArray extends TypedCollection
{
    protected BatchOperationError $type;
}
