<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingNotFoundExceptionCauseStackTraceItem;
use \TypedArray\TypedCollection;

final class RecordingNotFoundExceptionCauseStackTrace extends TypedCollection
{
    protected RecordingNotFoundExceptionCauseStackTraceItem $type;
}
