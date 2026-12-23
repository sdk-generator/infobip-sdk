<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SingleMessageInfo2;
use \TypedArray\TypedCollection;

final class RcsApiResponseMessages extends TypedCollection
{
    protected SingleMessageInfo2 $type;
}
