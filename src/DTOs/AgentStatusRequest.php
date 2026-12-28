<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AgentStatusGroup;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AgentStatusRequest extends DTO
{
    #[Required]
    public AgentStatusGroup $status;
}
