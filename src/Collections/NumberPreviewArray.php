<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NumberPreview;
use \TypedArray\TypedCollection;

final class NumberPreviewArray extends TypedCollection
{
    protected NumberPreview $type;
}
