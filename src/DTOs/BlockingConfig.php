<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BlockingConfigSensitivity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockingConfig extends DTO
{
    public string $application;

    #[Required]
    public string $configId;

    #[Required]
    public bool $enabled;

    public string $entity;

    #[Required]
    public BlockingConfigSensitivity $sensitivity;
}
