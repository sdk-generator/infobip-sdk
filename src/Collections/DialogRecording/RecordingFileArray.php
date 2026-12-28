<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\DialogRecording;

use \InfobipSDK\DTOs\DialogRecording\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingFileArray extends TypedCollection
{
    protected RecordingFile $type;
}
