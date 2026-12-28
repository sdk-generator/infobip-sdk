<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BlockingConfigSensitivity;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdatePlatformRequest extends DTO
{
    #[Required, Length(min: 32, max: 32)]
    public string $configId;

    public bool $enabled;

    public BlockingConfigSensitivity $sensitivity;
}
