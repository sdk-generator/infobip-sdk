<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PersonV3;
use \TypedArray\TypedCollection;

final class PagePersonV3Results extends TypedCollection
{
    protected PersonV3 $type;
}
