<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    BrandAuthenticationStatus, BrandIdentityStatus,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrar,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrationStatusPublic
};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandStatus extends DTO
{
    public BrandAuthenticationStatus $brandAuthenticationStatus;

    public BrandIdentityStatus $brandIdentityStatus;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrar $registrar;

    public string $rejectionReason;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandRegistrationStatusPublic $state;
}
