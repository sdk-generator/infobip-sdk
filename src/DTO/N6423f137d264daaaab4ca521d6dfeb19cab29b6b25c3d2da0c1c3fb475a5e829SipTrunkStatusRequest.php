<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkAdminStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N6423f137d264daaaab4ca521d6dfeb19cab29b6b25c3d2da0c1c3fb475a5e829SipTrunkStatusRequest extends DTO
{
    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611SipTrunkAdminStatus $adminStatus;
}
