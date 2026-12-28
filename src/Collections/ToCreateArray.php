<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ToCreate;
use \TypedArray\TypedCollection;

final class ToCreateArray extends TypedCollection
{
    protected ToCreate $type;
}
