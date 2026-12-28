<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallLog;
use \TypedArray\TypedCollection;

final class CallLogArray extends TypedCollection
{
    protected CallLog $type;
}
