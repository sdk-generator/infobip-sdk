<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallRecording3Files;
use \InfobipSDK\Enums\CallDirection;
use \SDKRuntime\Models\DTO;

final class CallRecording3 extends DTO
{
    public string $callId;

    public CallDirection $direction;

    public string $endpoint;

    public CallRecording3Files $files;

    public string $reason;

    public string $status;
}
