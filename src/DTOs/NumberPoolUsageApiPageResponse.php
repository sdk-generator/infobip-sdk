<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberPoolUsageApiResponseArray;
use \SDKRuntime\Models\DTO;

final class NumberPoolUsageApiPageResponse extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public NumberPoolUsageApiResponseArray $results;
}
