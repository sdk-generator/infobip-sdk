<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberCoverageKey extends DTO
{
    #[Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceType $resourceType;

    #[Pattern('^[A-Z]{2}$'), Length(min: 1)]
    public string $countryCode;

    public string $originalResourceName;

    #[Length(min: 0, max: 255)]
    public string $resource;

    public bool $shared;
}
