<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordedFile;
use \TypedArray\TypedCollection;

final class RecordingMetadataComposedFiles extends TypedCollection
{
    protected RecordedFile $type;
}
