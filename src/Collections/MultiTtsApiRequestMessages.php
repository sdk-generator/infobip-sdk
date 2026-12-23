<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MultiTtsApiMessage;
use \TypedArray\TypedCollection;

final class MultiTtsApiRequestMessages extends TypedCollection
{
    protected MultiTtsApiMessage $type;
}
