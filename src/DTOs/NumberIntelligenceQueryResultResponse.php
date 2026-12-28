<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\NumberIntelligenceQueryResultResponse\NiAttributes;
use \SDKRuntime\Models\DTO;

final class NumberIntelligenceQueryResultResponse extends DTO
{
    public MobileIdentityErrorInfoResponse $error;

    public NiAttributes $niAttributes;

    public string $token;
}
