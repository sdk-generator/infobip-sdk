<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ConversationAssigneeRole;
use \SDKRuntime\Models\DTO;

final class ConversationAssignee extends DTO
{
    public string $email;

    public string $id;

    public string $name;

    public ConversationAssigneeRole $role;
}
