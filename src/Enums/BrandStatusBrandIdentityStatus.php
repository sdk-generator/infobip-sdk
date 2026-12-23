<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandStatusBrandIdentityStatus: string
{
    case SELFDECLARED = 'SELF_DECLARED';
    case UNVERIFIED = 'UNVERIFIED';
    case VERIFIED = 'VERIFIED';
    case VETTEDVERIFIED = 'VETTED_VERIFIED';
}
