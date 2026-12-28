<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DialogLogResponse;
use \TypedArray\TypedCollection;

final class DialogLogResponseArray extends TypedCollection
{
    protected DialogLogResponse $type;
}
