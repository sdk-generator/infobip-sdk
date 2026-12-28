<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingServiceException;

use \InfobipSDK\DTOs\RecordingServiceException\Suppressed\Item;
use \TypedArray\TypedCollection;

final class Suppressed extends TypedCollection
{
    protected Item $type;
}
