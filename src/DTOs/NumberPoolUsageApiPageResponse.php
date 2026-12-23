<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberPoolUsageApiPageResponseResults;
use \SDKRuntime\Models\DTO;

final class NumberPoolUsageApiPageResponse extends DTO
{
    public PageInfo $paging;

    public NumberPoolUsageApiPageResponseResults $results;
}
