<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\SipTrunkActionStatus;
use \SDKRuntime\Models\DTO;

final class SipTrunkActionStatusResponse extends DTO
{
    public string $reason;

    public SipTrunkActionStatus $status;
}
