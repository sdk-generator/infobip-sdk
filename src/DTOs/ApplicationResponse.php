<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class ApplicationResponse extends DTO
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
