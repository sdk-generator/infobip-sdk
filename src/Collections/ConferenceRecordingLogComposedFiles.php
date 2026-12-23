<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicRecordingFile;
use \TypedArray\TypedCollection;

final class ConferenceRecordingLogComposedFiles extends TypedCollection
{
    protected PublicRecordingFile $type;
}
