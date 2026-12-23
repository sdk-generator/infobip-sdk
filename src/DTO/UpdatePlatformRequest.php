<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Sensitivity;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdatePlatformRequest extends DTO
{
    #[Required, Length(min: 32, max: 32)]
    public string $configId;

    public bool $enabled;

    public Sensitivity $sensitivity;
}
