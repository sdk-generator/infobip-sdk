<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AgentStatusChangedRole;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentStatusChanged extends DTO
{
    public string $email;

    #[Required]
    public string $id;

    #[Required]
    public Invoker $invoker;

    #[Required]
    public AgentStatusChangedRole $role;

    #[Required]
    public AgentStatus $status;

    public string $userId;
}
