<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PlatformParameters extends DTO
{
    #[Length(min: 1, max: 255)]
    public string $applicationId;

    #[Length(min: 1, max: 255)]
    public string $entityId;
}
