<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ParticipantSession extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public string $joinTime;

    public string $leaveTime;
}
