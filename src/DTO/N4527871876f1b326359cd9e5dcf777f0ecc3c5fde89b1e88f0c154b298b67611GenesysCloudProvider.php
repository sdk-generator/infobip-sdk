<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudRegion,
    N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusProviderTrunkType
};
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudProvider extends DTO
{
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PegasusProviderTrunkType $type;

    #[ResponseOnly]
    public string $inboundTerminationIdentifier;

    #[ResponseOnly]
    public string $outboundTerminationFQDN;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611GenesysCloudRegion $region;
}
