<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Sensitivity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Override extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public bool $enabled;

    #[Required]
    public Sensitivity $sensitivity;
}
