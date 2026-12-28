<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LineMessage;
use \TypedArray\TypedCollection;

final class LineMessageArray extends TypedCollection
{
    protected LineMessage $type;
}
