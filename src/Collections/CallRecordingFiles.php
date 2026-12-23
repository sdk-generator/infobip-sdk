<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingFile;
use \TypedArray\TypedCollection;

final class CallRecordingFiles extends TypedCollection
{
    protected RecordingFile $type;
}
