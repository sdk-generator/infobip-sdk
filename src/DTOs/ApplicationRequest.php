<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class ApplicationRequest extends DTO
{
    #[RequestOnly]
    public ApplicationConfiguration $configuration;

    #[RequestOnly]
    public bool $enabled;

    #[RequestOnly, Required]
    public string $name;
}
