<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecording2Files;
use \InfobipSDK\Enums\{Direction3, Status2};
use \SDKRuntime\Models\DTO;

final class CallRecording2 extends DTO
{
    public string $callId;

    public Direction3 $direction;

    public string $endpoint;

    public CallRecording2Files $files;

    public Platform3 $platform;

    public string $reason;

    public Status2 $status;
}
