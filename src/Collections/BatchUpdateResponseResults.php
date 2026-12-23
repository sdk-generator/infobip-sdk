<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchUpdateResult;
use \TypedArray\TypedCollection;

final class BatchUpdateResponseResults extends TypedCollection
{
    protected BatchUpdateResult $type;
}
