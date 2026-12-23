<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingServiceExceptionCauseSuppressedItem;
use \TypedArray\TypedCollection;

final class RecordingServiceExceptionCauseSuppressed extends TypedCollection
{
    protected RecordingServiceExceptionCauseSuppressedItem $type;
}
