<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SipTrunkPage\Results;
use \SDKRuntime\Models\DTO;

final class SipTrunkPage extends DTO
{
    public PageArticleListItemResponsePageInfo $paging;

    public Results $results;
}
