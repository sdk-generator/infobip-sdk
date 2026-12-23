<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApiKeyResponse;
use \TypedArray\TypedCollection;

final class ApiKeysApiKeys extends TypedCollection
{
    protected ApiKeyResponse $type;
}
