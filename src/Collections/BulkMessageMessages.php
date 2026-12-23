<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FailoverMessage;
use \TypedArray\TypedCollection;

final class BulkMessageMessages extends TypedCollection
{
    protected FailoverMessage $type;
}
