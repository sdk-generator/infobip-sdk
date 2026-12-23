<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageTagListItemResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageTagListItemResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageTagListItemResponseResults $results;
}
