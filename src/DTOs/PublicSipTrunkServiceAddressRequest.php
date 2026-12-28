<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicSipTrunkServiceAddressRequest extends DTO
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
