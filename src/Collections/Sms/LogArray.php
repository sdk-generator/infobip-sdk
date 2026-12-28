<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms;

use \InfobipSDK\DTOs\Sms\Log;
use \TypedArray\TypedCollection;

final class LogArray extends TypedCollection
{
    protected Log $type;
}
