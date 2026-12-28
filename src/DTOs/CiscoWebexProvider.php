<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CiscoWebexProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    #[Required]
    public string $ciscoUUID;
}
