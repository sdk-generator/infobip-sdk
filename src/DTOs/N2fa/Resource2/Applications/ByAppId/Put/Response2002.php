<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Applications\ByAppId\Put;

use \InfobipSDK\DTOs\ApplicationConfiguration;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    #[ResponseOnly]
    public string $applicationId;

    #[ResponseOnly]
    public ApplicationConfiguration $configuration;

    #[ResponseOnly]
    public bool $enabled;

    #[ResponseOnly]
    public string $name;
}
