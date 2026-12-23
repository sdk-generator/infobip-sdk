<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\UrlSecurityConfigType;
use \SDKRuntime\Models\DTO;

final class BasicUrlSecurityConfig2 extends DTO
{
    public UrlSecurityConfigType $type;

    public string $password;

    public string $username;
}
