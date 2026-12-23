<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Role;
use \SDKRuntime\Models\DTO;

final class ConversationAssignee extends DTO
{
    public string $email;

    public string $id;

    public string $name;

    public Role $role;
}
