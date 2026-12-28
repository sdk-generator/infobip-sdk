<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RecordedFileArray;
use \InfobipSDK\Collections\Callrouting\Resource1\Recordings\Get\CallRecordingArray;
use \SDKRuntime\Models\DTO;

final class RecordingMetadata extends DTO
{
    public CallRecordingArray $callRecordings;

    public RecordedFileArray $composedFiles;
}
