<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\LineOaMessage;
use \TypedArray\TypedCollection;

final class LineOaRequestMessages extends TypedCollection
{
    protected LineOaMessage $type;
}
