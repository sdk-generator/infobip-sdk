<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\SipTrunkAdminStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SipTrunkStatusRequest extends DTO
{
    #[Required]
    public SipTrunkAdminStatus $adminStatus;
}
