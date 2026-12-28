<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RcsSenderBaseData;
use \TypedArray\TypedCollection;

final class RcsSenderBaseDataArray extends TypedCollection
{
    protected RcsSenderBaseData $type;
}
