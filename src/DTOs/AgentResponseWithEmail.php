<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AgentRole, AgentStatusGroup};
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AgentResponseWithEmail extends DTO
{
    public AgentStatusGroup $availability;

    #[ResponseOnly]
    public string $createdAt;

    #[Required, Length(min: 0, max: 255)]
    public string $displayName;

    public string $email;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    public AgentRole $role;

    public AgentStatusGroup $status;

    #[ResponseOnly]
    public string $updatedAt;
}
