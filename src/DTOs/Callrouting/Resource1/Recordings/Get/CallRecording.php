<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Recordings\Get;

use \InfobipSDK\Collections\RecordedFileArray;
use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Models\DTO;

final class CallRecording extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public string $endpoint;

    public RecordedFileArray $files;

    public string $reason;

    public string $status;
}
