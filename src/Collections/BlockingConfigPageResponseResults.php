<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\BlockingConfig;
use \TypedArray\TypedCollection;

final class BlockingConfigPageResponseResults extends TypedCollection
{
    protected BlockingConfig $type;
}
