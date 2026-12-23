<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentRole,
    N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup
};
use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentResponseWithEmail extends DTO
{
    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup $availability;

    #[ResponseOnly]
    public string $createdAt;

    #[Required, Length(min: 0, max: 255)]
    public string $displayName;

    public string $email;

    public bool $enabled;

    #[ResponseOnly]
    public string $id;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentRole $role;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup $status;

    #[ResponseOnly]
    public string $updatedAt;
}
