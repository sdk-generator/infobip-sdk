<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseCampaignResults;
use \SDKRuntime\Models\DTO;

final class PageResponseCampaign extends DTO
{
    public PageInfo $paging;

    public PageResponseCampaignResults $results;
}
