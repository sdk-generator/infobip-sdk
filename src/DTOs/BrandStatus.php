<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BrandAuthenticationStatus, BrandIdentityStatus, BrandRegistrar, BrandRegistrationStatusPublic};
use \SDKRuntime\Models\DTO;

final class BrandStatus extends DTO
{
    public BrandAuthenticationStatus $brandAuthenticationStatus;

    public BrandIdentityStatus $brandIdentityStatus;

    public BrandRegistrar $registrar;

    public string $rejectionReason;

    public BrandRegistrationStatusPublic $state;
}
