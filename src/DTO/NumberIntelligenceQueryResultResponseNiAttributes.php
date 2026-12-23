<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NumberIntelligenceQueryResultResponseNiAttributes extends DTO
{
    public NumberIntelligenceQueryResultResponseNiAttributesNationalIdentityNumber $nationalIdentityNumber;

    public NumberIntelligenceQueryResultResponseNiAttributesSimSwap $simSwap;
}
