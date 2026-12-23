<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingComposedFiles extends TypedCollection
{
    protected RecordingFile $type;
}
