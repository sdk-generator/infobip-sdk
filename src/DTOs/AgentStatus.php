<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AgentStatusGroup;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentStatus extends DTO
{
    public AgentStatusGroup $group;

    #[Required]
    public string $id;

    public string $name;
}
