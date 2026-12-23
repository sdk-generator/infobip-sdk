<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId;

use \InfobipSDK\DTOs\ApplicationConfiguration;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[RequestOnly]
    public ApplicationConfiguration $configuration;

    #[RequestOnly]
    public bool $enabled;

    #[RequestOnly, Required]
    public string $name;
}
