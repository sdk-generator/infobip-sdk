<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BatchDeleteResult;
use \TypedArray\TypedCollection;

final class BatchDeleteResponseResults extends TypedCollection
{
    protected BatchDeleteResult $type;
}
