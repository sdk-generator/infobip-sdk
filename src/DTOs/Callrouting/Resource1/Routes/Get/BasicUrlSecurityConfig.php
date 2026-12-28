<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Callrouting\Resource1\Routes\Get;

use \InfobipSDK\Enums\UrlSecurityConfigType;
use \SDKRuntime\Attributes\{Length, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class BasicUrlSecurityConfig extends DTO
{
    #[Required]
    public UrlSecurityConfigType $type;

    #[RequestOnly, Required]
    public string $password;

    #[Required, Length(min: 1)]
    public string $username;
}
