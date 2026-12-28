<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Numbers;
use \TypedArray\TypedCollection;

final class NumbersArray extends TypedCollection
{
    protected Numbers $type;
}
