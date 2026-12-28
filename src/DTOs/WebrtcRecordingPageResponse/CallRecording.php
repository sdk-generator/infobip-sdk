<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WebrtcRecordingPageResponse;

use \InfobipSDK\Collections\WebrtcRecordingPageResponse\RecordingFileArray;
use \InfobipSDK\Enums\CallRecordingDirection;
use \InfobipSDK\Enums\CallRecording\Status;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    public string $callId;

    public CallRecordingDirection $direction;

    public string $endpoint;

    public RecordingFileArray $files;

    public Platform $platform;

    public string $reason;

    public Status $status;
}
