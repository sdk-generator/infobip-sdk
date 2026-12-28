<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MediaStreamingConfigRequest;

use \InfobipSDK\Enums\UrlSecurityConfigType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BasicUrlSecurityConfig extends DTO
{
    public UrlSecurityConfigType $type;

    #[Required]
    public string $password;

    #[Required]
    public string $username;
}
