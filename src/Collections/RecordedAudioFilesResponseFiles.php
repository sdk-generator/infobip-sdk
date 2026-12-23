<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordedIvrFile;
use \TypedArray\TypedCollection;

final class RecordedAudioFilesResponseFiles extends TypedCollection
{
    protected RecordedIvrFile $type;
}
