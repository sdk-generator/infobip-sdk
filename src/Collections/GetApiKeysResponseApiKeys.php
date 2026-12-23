<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApiKey;
use \TypedArray\TypedCollection;

final class GetApiKeysResponseApiKeys extends TypedCollection
{
    protected ApiKey $type;
}
