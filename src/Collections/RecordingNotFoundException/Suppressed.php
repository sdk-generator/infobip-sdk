<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingNotFoundException;

use \InfobipSDK\DTOs\RecordingNotFoundException\Suppressed\Item;
use \TypedArray\TypedCollection;

final class Suppressed extends TypedCollection
{
    protected Item $type;
}
