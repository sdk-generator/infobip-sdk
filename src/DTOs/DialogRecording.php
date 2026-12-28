<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecordingReadyProperties\CallRecordingArray;
use \InfobipSDK\Collections\DialogRecording\RecordingFileArray;
use \SDKRuntime\Models\DTO;

final class DialogRecording extends DTO
{
    public string $applicationId;

    public CallRecordingArray $callRecordings;

    public string $callsConfigurationId;

    public RecordingFileArray $composedFiles;

    public string $dialogId;

    public string $endTime;

    public string $entityId;

    public string $startTime;
}
