<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SuppressionInfo;
use \TypedArray\TypedCollection;

final class SuppressionInfoArray extends TypedCollection
{
    protected SuppressionInfo $type;
}
