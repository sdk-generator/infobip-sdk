<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NcLog;
use \TypedArray\TypedCollection;

final class NcLogResponseResults extends TypedCollection
{
    protected NcLog $type;
}
