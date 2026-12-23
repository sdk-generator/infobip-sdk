<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\NumberResourceFilterCapabilities;
use \InfobipSDK\Enums\IbResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class NumberResourceFilter extends DTO
{
    #[Required]
    public IbResourceType $resourceType;

    public NumberResourceFilterCapabilities $capabilities;

    #[Pattern('^[A-Z]{2}$')]
    public string $countryCode;

    #[Length(min: 1, max: 255)]
    public string $number;
}
