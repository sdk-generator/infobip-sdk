<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BlockingConfig;
use \TypedArray\TypedCollection;

final class BlockingConfigPageResponseResults extends TypedCollection
{
    protected BlockingConfig $type;
}
