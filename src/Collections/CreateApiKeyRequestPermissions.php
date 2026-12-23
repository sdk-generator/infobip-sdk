<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\CreateApiKeyRequestPermissions as CreateApiKeyRequestPermissions2;
use \TypedArray\TypedCollection;

final class CreateApiKeyRequestPermissions extends TypedCollection
{
    protected CreateApiKeyRequestPermissions2 $type;
}
