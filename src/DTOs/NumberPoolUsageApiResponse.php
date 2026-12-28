<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NumberPoolUsageApiResponse extends DTO
{
    public string $campaignId;

    public string $campaignName;

    public string $numberPoolId;
}
