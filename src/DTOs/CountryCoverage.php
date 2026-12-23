<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CountryCoverageProviders;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CountryCoverage extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public CountryCoverageProviders $providers;
}
