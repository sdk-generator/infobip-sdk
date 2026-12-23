<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AgentRole, AgentStatusGroup};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AgentRequest extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $displayName;

    public bool $enabled;

    public AgentRole $role;

    public AgentStatusGroup $status;
}
