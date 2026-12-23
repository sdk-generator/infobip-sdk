<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingServiceException\Cause\Suppressed\Item;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseSuppressed extends TypedCollection
{
    protected Item $type;
}
