<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Models\DTO;

final class MicrosoftDirectRoutingProvider extends DTO
{
    public PegasusProviderTrunkType $type;
}
