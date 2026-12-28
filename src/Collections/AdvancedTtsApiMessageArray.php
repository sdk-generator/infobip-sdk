<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AdvancedTtsApiMessage;
use \TypedArray\TypedCollection;

final class AdvancedTtsApiMessageArray extends TypedCollection
{
    protected AdvancedTtsApiMessage $type;
}
