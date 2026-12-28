<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingNotFoundException\Cause;

use \InfobipSDK\DTOs\RecordingNotFoundException\Cause\Suppressed\Item;
use \TypedArray\TypedCollection;

final class Suppressed extends TypedCollection
{
    protected Item $type;
}
