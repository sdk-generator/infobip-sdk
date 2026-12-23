<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Group;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentStatus extends DTO
{
    public Group $group;

    #[Required]
    public string $id;

    public string $name;
}
