<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ContextCapabilityList;
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14Context extends DTO
{
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ContextCapabilityList $capabilityList;

    public string $group;

    public string $intent;

    public string $locale;

    public string $referenceId;

    public string $userPhoneNumber;
}
