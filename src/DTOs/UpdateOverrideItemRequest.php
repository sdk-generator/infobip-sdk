<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Sensitivity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateOverrideItemRequest extends DTO
{
    #[Required]
    public string $countryCode;

    public bool $enabled;

    public Sensitivity $sensitivity;
}
