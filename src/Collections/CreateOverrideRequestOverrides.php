<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\OverrideItemRequest;
use \TypedArray\TypedCollection;

final class CreateOverrideRequestOverrides extends TypedCollection
{
    protected OverrideItemRequest $type;
}
