<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionSuppressedItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionSuppressed extends TypedCollection
{
    protected RecordingNotFoundExceptionSuppressedItem $type;
}
