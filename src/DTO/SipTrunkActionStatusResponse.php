<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\SipTrunkActionStatus;
use \SDKRuntime\Models\DTO;

final class SipTrunkActionStatusResponse extends DTO
{
    public string $reason;

    public SipTrunkActionStatus $status;
}
