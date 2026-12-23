<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BillingPackageType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingPackage extends DTO
{
    public string $addressId;

    public string $countryCode;

    #[Required]
    public BillingPackageType $packageType;
}
