<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BatchCreateResult;
use \TypedArray\TypedCollection;

final class BatchCreateResponseResults extends TypedCollection
{
    protected BatchCreateResult $type;
}
