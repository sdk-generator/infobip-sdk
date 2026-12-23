<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    BrandRegistrar, BrandRegistrationStatusPublic, BrandStatusBrandAuthenticationStatus, BrandStatusBrandIdentityStatus
};
use \SDKRuntime\Models\DTO;

final class BrandStatus extends DTO
{
    public BrandStatusBrandAuthenticationStatus $brandAuthenticationStatus;

    public BrandStatusBrandIdentityStatus $brandIdentityStatus;

    public BrandRegistrar $registrar;

    public string $rejectionReason;

    public BrandRegistrationStatusPublic $state;
}
