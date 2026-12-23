<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AgentRole, AgentStatusGroup};
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AgentResponse extends DTO
{
    public AgentStatusGroup $availability;

    #[ResponseOnly]
    public string $createdAt;

    #[Required, Length(min: 0, max: 255)]
    public string $displayName;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    public AgentRole $role;

    public AgentStatusGroup $status;

    public string $title;

    #[ResponseOnly]
    public string $updatedAt;
}
