<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordedFile;
use \TypedArray\TypedCollection;

final class RecordingMetadataComposedFiles extends TypedCollection
{
    protected RecordedFile $type;
}
