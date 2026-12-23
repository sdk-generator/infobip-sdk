<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApiKeyResponse;
use \TypedArray\TypedCollection;

final class ApiKeysApiKeys extends TypedCollection
{
    protected ApiKeyResponse $type;
}
