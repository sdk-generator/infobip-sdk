<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\People\Resource2\Companies\Batch\Post;

use \InfobipSDK\DTOs\People\Resource2\Companies\Batch\Post\BatchCreateResult;
use \TypedArray\TypedCollection;

final class BatchCreateResultArray extends TypedCollection
{
    protected BatchCreateResult $type;
}
