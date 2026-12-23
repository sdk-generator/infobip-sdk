<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiKey;
use \TypedArray\TypedCollection;

final class GetApiKeysResponseApiKeys extends TypedCollection
{
    protected ApiKey $type;
}
