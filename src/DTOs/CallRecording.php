<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecordingFiles;
use \InfobipSDK\Enums\{CallRecordingDirection, CallRecordingStatus};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public CallRecordingDirection $direction;

    public string $endpoint;

    public CallRecordingFiles $files;

    public string $reason;

    public CallRecordingStatus $status;
}
