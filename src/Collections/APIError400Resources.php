<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\APIErrorResources;
use \TypedArray\TypedCollection;

final class APIError400Resources extends TypedCollection
{
    protected APIErrorResources $type;
}
