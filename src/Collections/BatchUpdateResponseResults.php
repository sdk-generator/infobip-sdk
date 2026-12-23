<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchUpdateResult;
use \TypedArray\TypedCollection;

final class BatchUpdateResponseResults extends TypedCollection
{
    protected BatchUpdateResult $type;
}
