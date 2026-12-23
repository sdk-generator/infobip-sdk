<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{DialogRecordingLogCallRecordings, DialogRecordingLogComposedFiles};
use \SDKRuntime\Models\DTO;

final class DialogRecordingLog extends DTO
{
    public DialogRecordingLogCallRecordings $callRecordings;

    public DialogRecordingLogComposedFiles $composedFiles;
}
