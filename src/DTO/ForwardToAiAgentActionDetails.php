<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Models\DTO;

final class ForwardToAiAgentActionDetails extends DTO
{
    public string $description;

    public MoActionType $type;

    public int $voiceAgentConfigurationId;
}
