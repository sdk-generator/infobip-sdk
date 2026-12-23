<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"providers":{"uniqueItems":true}}}')]
final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913CountryProviders extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required]
    public Strings $providers;
}
