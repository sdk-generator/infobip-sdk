<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AlphaResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AlphaResourceFilter extends DTO
{
    #[Required]
    public AlphaResourceFilterResourceType $resourceType;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Length(min: 1, max: 255)]
    public string $senderName;
}
