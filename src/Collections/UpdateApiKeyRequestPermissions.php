<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\UpdateApiKeyRequestPermissions as UpdateApiKeyRequestPermissions2;
use \TypedArray\TypedCollection;

final class UpdateApiKeyRequestPermissions extends TypedCollection
{
    protected UpdateApiKeyRequestPermissions2 $type;
}
