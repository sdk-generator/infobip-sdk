<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MatchModel2;
use \SDKRuntime\Models\DTO;

final class NumberIntelligenceQueryResultResponseNiAttributesNationalIdentityNumber extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public MatchModel2 $match;
}
