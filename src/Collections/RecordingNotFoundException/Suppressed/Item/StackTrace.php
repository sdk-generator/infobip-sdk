<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingNotFoundException\Suppressed\Item;

use \InfobipSDK\DTOs\RecordingNotFoundException\Suppressed\Item\StackTrace\Item;
use \TypedArray\TypedCollection;

final class StackTrace extends TypedCollection
{
    protected Item $type;
}
