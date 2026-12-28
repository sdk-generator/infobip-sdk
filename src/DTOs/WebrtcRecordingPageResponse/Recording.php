<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WebrtcRecordingPageResponse;

use \InfobipSDK\Collections\WebrtcRecordingPageResponse\{CallRecordingArray, RecordingFileArray};
use \SDKRuntime\Models\DTO;

final class Recording extends DTO
{
    public CallRecordingArray $callRecordings;

    public RecordingFileArray $composedFiles;
}
