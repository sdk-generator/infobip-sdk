<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionStackTrace extends TypedCollection
{
    protected RecordingNotFoundExceptionStackTraceItem $type;
}
