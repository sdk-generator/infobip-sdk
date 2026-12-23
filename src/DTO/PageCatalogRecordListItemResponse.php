<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageCatalogRecordListItemResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageCatalogRecordListItemResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageCatalogRecordListItemResponseResults $results;
}
