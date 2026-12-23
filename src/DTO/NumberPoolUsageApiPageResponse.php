<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\NumberPoolUsageApiPageResponseResults;
use \SDKRuntime\Models\DTO;

final class NumberPoolUsageApiPageResponse extends DTO
{
    public PageInfo $paging;

    public NumberPoolUsageApiPageResponseResults $results;
}
