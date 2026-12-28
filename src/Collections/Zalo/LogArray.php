<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Zalo;

use \InfobipSDK\DTOs\Zalo\Log;
use \TypedArray\TypedCollection;

final class LogArray extends TypedCollection
{
    protected Log $type;
}
