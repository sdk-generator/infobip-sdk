<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes;

use \InfobipSDK\DTOs\MobileIdentityErrorInfoResponse;
use \InfobipSDK\Enums\NumberIntelligenceQueryResultResponse\NiAttributes\NationalIdentityNumberMatchModel;
use \SDKRuntime\Models\DTO;

final class NationalIdentityNumber extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public NationalIdentityNumberMatchModel $match;
}
