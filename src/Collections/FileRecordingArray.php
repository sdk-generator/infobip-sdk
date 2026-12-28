<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FileRecording;
use \TypedArray\TypedCollection;

final class FileRecordingArray extends TypedCollection
{
    protected FileRecording $type;
}
