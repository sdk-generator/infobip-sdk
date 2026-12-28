<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\StoredMoConfiguration;
use \TypedArray\TypedCollection;

final class StoredMoConfigurationArray extends TypedCollection
{
    protected StoredMoConfiguration $type;
}
