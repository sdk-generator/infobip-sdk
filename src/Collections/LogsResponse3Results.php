<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Log;
use \TypedArray\TypedCollection;

final class LogsResponse3Results extends TypedCollection
{
    protected Log $type;
}
