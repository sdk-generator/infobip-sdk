<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageCategoryItemResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageCategoryItemResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageCategoryItemResponseResults $results;
}
