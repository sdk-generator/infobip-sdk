<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\Cause\Suppressed\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseSuppressed extends TypedCollection
{
    protected Item $type;
}
