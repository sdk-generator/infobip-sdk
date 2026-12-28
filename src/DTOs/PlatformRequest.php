<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PlatformRequest extends DTO
{
    #[Required]
    public string $application;

    public string $entity;
}
