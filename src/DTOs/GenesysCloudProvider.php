<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{GenesysCloudRegion, PegasusProviderTrunkType};
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class GenesysCloudProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    #[ResponseOnly]
    public string $inboundTerminationIdentifier;

    #[ResponseOnly]
    public string $outboundTerminationFQDN;

    #[Required]
    public GenesysCloudRegion $region;
}
