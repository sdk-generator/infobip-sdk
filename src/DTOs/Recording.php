<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RecordingCallRecordings, RecordingComposedFiles};
use \SDKRuntime\Models\DTO;

final class Recording extends DTO
{
    public RecordingCallRecordings $callRecordings;

    public RecordingComposedFiles $composedFiles;
}
