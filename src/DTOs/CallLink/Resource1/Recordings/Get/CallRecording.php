<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Recordings\Get;

use \InfobipSDK\Collections\CallLink\Resource1\Recordings\Get\RecordingFileArray;
use \InfobipSDK\Enums\WebrtcDirection;
use \InfobipSDK\Enums\Webrtc\Resource1\Recordings\Get\Status;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public WebrtcDirection $direction;

    public string $endpoint;

    public RecordingFileArray $files;

    public string $reason;

    public Status $status;
}
