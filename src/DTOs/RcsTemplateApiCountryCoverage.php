<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTemplateProviderStatusDetailsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTemplateApiCountryCoverage extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public RcsTemplateProviderStatusDetailsArray $providers;
}
