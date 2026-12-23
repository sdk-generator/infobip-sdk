<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecordingFiles;
use \InfobipSDK\Enums\{Direction3, Status2};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public Direction3 $direction;

    public string $endpoint;

    public CallRecordingFiles $files;

    public string $reason;

    public Status2 $status;
}
