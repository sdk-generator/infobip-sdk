<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eCallType;
use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class N5305ca722d832817d411146f95eba84c3530f174d0fd6b1f72c09c5c2fbb1063WebrtcApplication extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'WEBRTC';

    public N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eCallType $callType;

    public string $endTime;

    public string $id;

    public string $roomId;

    public string $roomName;

    public string $startTime;
}
