<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse;

use \InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes\{NationalIdentityNumber, SimSwap};
use \SDKRuntime\Models\DTO;

final class NiAttributes extends DTO
{
    public NationalIdentityNumber $nationalIdentityNumber;

    public SimSwap $simSwap;
}
