<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberIntelligenceQueryResultResponseNiAttributesSimSwap extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public NumberIntelligenceQueryResultResponseNiAttributesSimSwapNetworkInfo $networkInfo;

    public bool $simSwapOccurred;
}
