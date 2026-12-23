<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AdvancedTtsApiMessage;
use \TypedArray\TypedCollection;

final class AdvancedTtsApiRequestMessages extends TypedCollection
{
    protected AdvancedTtsApiMessage $type;
}
