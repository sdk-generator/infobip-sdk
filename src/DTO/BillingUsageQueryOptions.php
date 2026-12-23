<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingUsageQueryOptions extends DTO
{
    public bool $includeUnfinalizedData;
}
