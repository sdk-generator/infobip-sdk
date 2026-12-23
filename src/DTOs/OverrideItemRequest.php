<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OverrideItemRequestSensitivity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OverrideItemRequest extends DTO
{
    #[Required]
    public string $countryCode;

    public bool $enabled;

    public OverrideItemRequestSensitivity $sensitivity;
}
