<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes;

use \InfobipSDK\DTOs\MobileIdentityErrorInfoResponse;
use \InfobipSDK\Enums\MatchModel2;
use \SDKRuntime\Models\DTO;

final class NationalIdentityNumber extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public MatchModel2 $match;
}
