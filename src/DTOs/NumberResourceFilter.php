<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberResourceFilter\Capabilities;
use \InfobipSDK\Enums\AlphaResourceFilterResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class NumberResourceFilter extends DTO
{
    #[Required]
    public AlphaResourceFilterResourceType $resourceType;

    public Capabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Length(min: 1, max: 255)]
    public string $number;
}
