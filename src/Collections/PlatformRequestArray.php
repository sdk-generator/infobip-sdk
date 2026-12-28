<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PlatformRequest;
use \TypedArray\TypedCollection;

final class PlatformRequestArray extends TypedCollection
{
    protected PlatformRequest $type;
}
