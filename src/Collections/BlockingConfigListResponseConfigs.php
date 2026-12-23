<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\BlockingConfig;
use \TypedArray\TypedCollection;

final class BlockingConfigListResponseConfigs extends TypedCollection
{
    protected BlockingConfig $type;
}
