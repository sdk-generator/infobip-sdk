<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NetworkViewArray;
use \SDKRuntime\Models\DTO;

final class IbResourceCoverage extends DTO
{
    public bool $inbound;

    public NetworkViewArray $outbound;
}
