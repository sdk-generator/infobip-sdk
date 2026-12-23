<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MmsAdvancedMessage;
use \TypedArray\TypedCollection;

final class MmsAdvancedRequestMessages extends TypedCollection
{
    protected MmsAdvancedMessage $type;
}
