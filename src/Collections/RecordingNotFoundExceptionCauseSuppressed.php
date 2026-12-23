<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionCauseSuppressedItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseSuppressed extends TypedCollection
{
    protected RecordingNotFoundExceptionCauseSuppressedItem $type;
}
