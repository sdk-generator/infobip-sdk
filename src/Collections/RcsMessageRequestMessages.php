<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RcsMessage;
use \TypedArray\TypedCollection;

final class RcsMessageRequestMessages extends TypedCollection
{
    protected RcsMessage $type;
}
