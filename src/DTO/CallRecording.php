<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallRecordingFiles;
use \InfobipSDK\Enums\{CallDirection, RecordingStatus2};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public CallDirection $direction;

    public string $endpoint;

    public CallRecordingFiles $files;

    public string $reason;

    public RecordingStatus2 $status;
}
