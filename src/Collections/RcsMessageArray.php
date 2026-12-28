<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsMessage;
use \TypedArray\TypedCollection;

final class RcsMessageArray extends TypedCollection
{
    protected RcsMessage $type;
}
