<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AgentStatusChangedRole;
use \SDKRuntime\Models\DTO;

final class ConversationAssignee extends DTO
{
    public string $email;

    public string $id;

    public string $name;

    public AgentStatusChangedRole $role;
}
