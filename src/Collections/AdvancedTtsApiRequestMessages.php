<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AdvancedTtsApiMessage;
use \TypedArray\TypedCollection;

final class AdvancedTtsApiRequestMessages extends TypedCollection
{
    protected AdvancedTtsApiMessage $type;
}
