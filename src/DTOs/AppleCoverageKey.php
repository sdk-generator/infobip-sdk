<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleCoverageKey extends DTO
{
    #[Required]
    public IbResourceType $resourceType;

    #[Required, Pattern('^[A-Z]{2}$'), Length(min: 1)]
    public string $countryCode;

    public string $displayName;

    #[Required, Length(min: 0, max: 255)]
    public string $resource;
}
