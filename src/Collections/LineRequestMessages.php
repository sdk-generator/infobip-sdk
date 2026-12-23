<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\LineMessage;
use \TypedArray\TypedCollection;

final class LineRequestMessages extends TypedCollection
{
    protected LineMessage $type;
}
