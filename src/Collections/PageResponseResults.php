<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SssV2;
use \TypedArray\TypedCollection;

final class PageResponseResults extends TypedCollection
{
    protected SssV2 $type;
}
