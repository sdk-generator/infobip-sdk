<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AssignAgentApiRequest extends DTO
{
    #[Required, Length(min: 0, max: 255)]
    public string $agentId;
}
