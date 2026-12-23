<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CallType;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class WebrtcApplication extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'WEBRTC';

    public CallType $callType;

    public string $endTime;

    public string $id;

    public string $roomId;

    public string $roomName;

    public string $startTime;
}
