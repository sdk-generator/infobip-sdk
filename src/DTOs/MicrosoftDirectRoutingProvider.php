<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Models\DTO;

final class MicrosoftDirectRoutingProvider extends DTO
{
    public PegasusProviderTrunkType $type;
}
