<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CreateApiKeyRequest;

use \InfobipSDK\Enums\CreateApiKeyRequestPermissions;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected CreateApiKeyRequestPermissions $type;
}
