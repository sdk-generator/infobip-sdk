<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N7635fa9e013ed171bbe9743a6ca322c3b2b29e7574931e38f0de0bda9687aadfEmergencyAddress extends DTO
{
    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Address $address;

    #[Required]
    public bool $enabled;
}
