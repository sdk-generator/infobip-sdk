<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Provisioning;

use \InfobipSDK\Collections\SssV2Array;
use \InfobipSDK\DTOs\PageArticleListItemResponsePageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageResponse extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public SssV2Array $results;
}
