<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Models\DTO;

final class CiscoWebexProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    public string $ciscoUUID;
}
