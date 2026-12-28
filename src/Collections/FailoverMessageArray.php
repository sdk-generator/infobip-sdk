<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FailoverMessage;
use \TypedArray\TypedCollection;

final class FailoverMessageArray extends TypedCollection
{
    protected FailoverMessage $type;
}
