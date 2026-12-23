<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class Update2faApplicationResponse2002 extends DTO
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
