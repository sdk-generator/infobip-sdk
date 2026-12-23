<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{GenesysCloudRegion, PegasusProviderTrunkType};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class GenesysCloudProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    #[ResponseOnly]
    public string $inboundTerminationIdentifier;

    #[ResponseOnly]
    public string $outboundTerminationFQDN;

    public GenesysCloudRegion $region;
}
