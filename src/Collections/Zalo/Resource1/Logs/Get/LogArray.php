<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Zalo\Resource1\Logs\Get;

use \InfobipSDK\DTOs\Zalo\Resource1\Logs\Get\Log;
use \TypedArray\TypedCollection;

final class LogArray extends TypedCollection
{
    protected Log $type;
}
