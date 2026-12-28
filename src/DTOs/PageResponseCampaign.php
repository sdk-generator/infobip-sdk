<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseCampaign\Results;
use \SDKRuntime\Models\DTO;

final class PageResponseCampaign extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public Results $results;
}
