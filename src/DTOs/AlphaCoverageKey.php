<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AlphaCoverageKey extends DTO
{
    #[Required]
    public IbResourceType $resourceType;

    #[Pattern('^[A-Z]{2}$'), Length(min: 1)]
    public string $countryCode;

    #[Length(min: 0, max: 255)]
    public string $senderName;
}
