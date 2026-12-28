<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RecordingPage;

use \InfobipSDK\Collections\RecordingPage\RecordingFileArray;
use \InfobipSDK\Enums\CallRecordingDirection;
use \InfobipSDK\Enums\CallRecording\Status;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public CallRecordingDirection $direction;

    public string $endpoint;

    public RecordingFileArray $files;

    public string $reason;

    public Status $status;
}
