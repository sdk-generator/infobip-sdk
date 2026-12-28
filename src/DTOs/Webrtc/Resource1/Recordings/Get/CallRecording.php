<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webrtc\Resource1\Recordings\Get;

use \InfobipSDK\Collections\Webrtc\Resource1\Recordings\Get\RecordingFileArray;
use \InfobipSDK\Enums\WebrtcDirection;
use \InfobipSDK\Enums\Webrtc\Resource1\Recordings\Get\Status;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    public string $callId;

    public WebrtcDirection $direction;

    public string $endpoint;

    public RecordingFileArray $files;

    public Platform $platform;

    public string $reason;

    public Status $status;
}
