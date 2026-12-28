<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingPage;

use \InfobipSDK\DTOs\RecordingPage\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingFileArray extends TypedCollection
{
    protected RecordingFile $type;
}
