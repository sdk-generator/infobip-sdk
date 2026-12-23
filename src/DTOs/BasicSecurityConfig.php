<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SecurityConfigType;
use \SDKRuntime\Models\DTO;

final class BasicSecurityConfig extends DTO
{
    public SecurityConfigType $type;

    public string $password;

    public string $username;
}
