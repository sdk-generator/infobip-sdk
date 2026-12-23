<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ResourceCapabilityChannel;
use \SDKRuntime\Models\DTO;

final class IbResourceCapability extends DTO
{
    public ResourceCapabilityChannel $channel;

    public IbResourceCoverage $coverage;
}
