<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingComposedFiles extends TypedCollection
{
    protected RecordingFile $type;
}
