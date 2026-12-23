<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ParticipantSession extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public string $joinTime;

    public string $leaveTime;
}
