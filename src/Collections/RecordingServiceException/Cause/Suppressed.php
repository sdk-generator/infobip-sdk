<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException\Cause;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\Suppressed\Item;
use \TypedArray\TypedCollection;

final class Suppressed extends TypedCollection
{
    protected Item $type;
}
