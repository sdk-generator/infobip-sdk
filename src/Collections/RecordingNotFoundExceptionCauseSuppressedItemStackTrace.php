<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionCauseSuppressedItemStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseSuppressedItemStackTrace extends TypedCollection
{
    protected RecordingNotFoundExceptionCauseSuppressedItemStackTraceItem $type;
}
