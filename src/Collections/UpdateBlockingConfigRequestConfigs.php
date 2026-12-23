<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UpdatePlatformRequest;
use \TypedArray\TypedCollection;

final class UpdateBlockingConfigRequestConfigs extends TypedCollection
{
    protected UpdatePlatformRequest $type;
}
