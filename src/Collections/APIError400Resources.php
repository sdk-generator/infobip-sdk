<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\APIErrorResources;
use \TypedArray\TypedCollection;

final class APIError400Resources extends TypedCollection
{
    protected APIErrorResources $type;
}
