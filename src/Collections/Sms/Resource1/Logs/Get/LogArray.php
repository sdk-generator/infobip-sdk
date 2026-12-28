<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms\Resource1\Logs\Get;

use \InfobipSDK\DTOs\Sms\Resource1\Logs\Get\Log;
use \TypedArray\TypedCollection;

final class LogArray extends TypedCollection
{
    protected Log $type;
}
