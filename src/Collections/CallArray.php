<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Call;
use \TypedArray\TypedCollection;

final class CallArray extends TypedCollection
{
    protected Call $type;
}
