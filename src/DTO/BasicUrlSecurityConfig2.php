<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\SecurityConfigType;
use \SDKRuntime\Models\DTO;

final class BasicUrlSecurityConfig2 extends DTO
{
    public SecurityConfigType $type;

    public string $password;

    public string $username;
}
