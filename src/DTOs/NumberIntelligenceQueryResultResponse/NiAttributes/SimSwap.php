<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes;

use \InfobipSDK\DTOs\MobileIdentityErrorInfoResponse;
use \InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes\SimSwap\NetworkInfo;
use \SDKRuntime\Models\DTO;

final class SimSwap extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public NetworkInfo $networkInfo;

    public bool $simSwapOccurred;
}
