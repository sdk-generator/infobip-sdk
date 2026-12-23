<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Context2CapabilityList;
use \SDKRuntime\Models\DTO;

final class Context2 extends DTO
{
    public Context2CapabilityList $capabilityList;

    public string $group;

    public string $intent;

    public string $locale;

    public string $referenceId;

    public string $userPhoneNumber;
}
