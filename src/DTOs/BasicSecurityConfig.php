<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SecurityConfigType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BasicSecurityConfig extends DTO
{
    public SecurityConfigType $type;

    #[Required]
    public string $password;

    #[Required]
    public string $username;
}
