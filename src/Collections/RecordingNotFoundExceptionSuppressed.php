<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingNotFoundException\Suppressed\Item;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionSuppressed extends TypedCollection
{
    protected Item $type;
}
