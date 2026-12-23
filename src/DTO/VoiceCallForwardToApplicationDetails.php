<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class VoiceCallForwardToApplicationDetails extends DTO
{
    public string $description;

    public MoActionType $type;

    #[Length(min: 1)]
    public string $applicationId;
}
