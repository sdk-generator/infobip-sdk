<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\OmniLog;
use \TypedArray\TypedCollection;

final class OmniLogsResponseResults extends TypedCollection
{
    protected OmniLog $type;
}
