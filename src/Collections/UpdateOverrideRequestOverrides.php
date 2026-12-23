<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpdateOverrideItemRequest;
use \TypedArray\TypedCollection;

final class UpdateOverrideRequestOverrides extends TypedCollection
{
    protected UpdateOverrideItemRequest $type;
}
