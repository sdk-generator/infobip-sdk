<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IamPersonV22;
use \TypedArray\TypedCollection;

final class BatchCreateRequest2People extends TypedCollection
{
    protected IamPersonV22 $type;
}
