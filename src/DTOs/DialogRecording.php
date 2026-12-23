<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{DialogRecordingCallRecordings, DialogRecordingComposedFiles};
use \SDKRuntime\Models\DTO;

final class DialogRecording extends DTO
{
    public string $applicationId;

    public DialogRecordingCallRecordings $callRecordings;

    public string $callsConfigurationId;

    public DialogRecordingComposedFiles $composedFiles;

    public string $dialogId;

    public string $endTime;

    public string $entityId;

    public string $startTime;
}
