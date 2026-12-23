<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Role;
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
    public Role $role;

    #[Required]
    public AgentStatus $status;

    public string $userId;
}
