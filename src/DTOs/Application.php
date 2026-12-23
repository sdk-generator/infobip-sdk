<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Application extends DTO
{
    #[Required, Length(max: 255)]
    public string $applicationId;

    #[Length(max: 255)]
    public string $applicationName;
}
