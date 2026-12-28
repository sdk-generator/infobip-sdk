<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Recordings\Get;

use \InfobipSDK\Collections\CallLink\Resource1\Recordings\Get\{CallRecordingArray, RecordingFileArray};
use \SDKRuntime\Models\DTO;

final class Recording extends DTO
{
    public CallRecordingArray $callRecordings;

    public RecordingFileArray $composedFiles;
}
