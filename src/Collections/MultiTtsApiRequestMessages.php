<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MultiTtsApiMessage;
use \TypedArray\TypedCollection;

final class MultiTtsApiRequestMessages extends TypedCollection
{
    protected MultiTtsApiMessage $type;
}
