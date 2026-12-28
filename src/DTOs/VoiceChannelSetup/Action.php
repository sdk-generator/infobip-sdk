<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\VoiceChannelSetup;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Models\DTO;

final class Action extends DTO
{
    public string $description;

    public MoActionType $type;
}
