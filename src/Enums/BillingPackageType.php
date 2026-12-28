<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BillingPackageType: string
{
    case METERED = 'METERED';
    case UNLIMITED = 'UNLIMITED';
}
