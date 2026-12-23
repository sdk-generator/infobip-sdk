<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallRecording2Files;
use \InfobipSDK\Enums\{CallDirection, RecordingStatus2};
use \SDKRuntime\Models\DTO;

final class CallRecording2 extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public string $endpoint;

    public CallRecording2Files $files;

    public Platform3 $platform;

    public string $reason;

    public RecordingStatus2 $status;
}
