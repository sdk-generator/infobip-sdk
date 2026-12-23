<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"providers":{"uniqueItems":true}}}')]
final class CountryProviders extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public Strings $providers;
}
