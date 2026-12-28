<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WebrtcRecordingPageResponse;

use \InfobipSDK\DTOs\WebrtcRecordingPageResponse\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingFileArray extends TypedCollection
{
    protected RecordingFile $type;
}
