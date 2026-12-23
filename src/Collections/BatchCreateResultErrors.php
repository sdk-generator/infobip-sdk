<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchOperationError;
use \TypedArray\TypedCollection;

final class BatchCreateResultErrors extends TypedCollection
{
    protected BatchOperationError $type;
}
