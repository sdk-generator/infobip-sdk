<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingUsageQueryOptions extends DTO
{
    public bool $includeUnfinalizedData;
}
