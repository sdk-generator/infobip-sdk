<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RecordedFileArray;
use \InfobipSDK\Collections\RecordingMetadata\CallRecordingArray;
use \SDKRuntime\Models\DTO;

final class RecordingMetadata extends DTO
{
    public CallRecordingArray $callRecordings;

    public RecordedFileArray $composedFiles;
}
