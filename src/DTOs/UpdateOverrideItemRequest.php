<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BlockingConfigSensitivity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateOverrideItemRequest extends DTO
{
    #[Required]
    public string $countryCode;

    public bool $enabled;

    public BlockingConfigSensitivity $sensitivity;
}
