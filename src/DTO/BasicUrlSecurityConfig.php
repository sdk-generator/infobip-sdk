<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\SecurityConfigType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class BasicUrlSecurityConfig extends DTO
{
    #[Required]
    public SecurityConfigType $type;

    #[RequestOnly]
    public string $password;

    #[Length(min: 1)]
    public string $username;
}
