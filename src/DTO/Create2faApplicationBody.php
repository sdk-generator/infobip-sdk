<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class Create2faApplicationBody extends DTO
{
    #[RequestOnly]
    public ApplicationConfiguration $configuration;

    #[RequestOnly]
    public bool $enabled;

    #[RequestOnly, Required]
    public string $name;
}
