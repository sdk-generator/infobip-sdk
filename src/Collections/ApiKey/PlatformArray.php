<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ApiKey;

use \InfobipSDK\DTOs\ApiKey\Platform;
use \TypedArray\TypedCollection;

final class PlatformArray extends TypedCollection
{
    protected Platform $type;
}
