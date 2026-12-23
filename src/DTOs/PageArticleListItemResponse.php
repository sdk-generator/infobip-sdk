<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageArticleListItemResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageArticleListItemResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageArticleListItemResponseResults $results;
}
