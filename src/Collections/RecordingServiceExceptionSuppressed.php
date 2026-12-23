<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionSuppressedItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionSuppressed extends TypedCollection
{
    protected RecordingServiceExceptionSuppressedItem $type;
}
