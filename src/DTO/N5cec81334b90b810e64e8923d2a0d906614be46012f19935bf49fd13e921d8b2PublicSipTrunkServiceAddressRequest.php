<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2PublicSipTrunkServiceAddressRequest extends DTO
{
    #[Required]
    public string $city;

    #[Required]
    public string $countryCode;

    public string $countryRegionCode;

    #[Required]
    public string $name;

    #[Required]
    public string $postCode;

    #[Required]
    public string $street;

    public string $suite;
}
