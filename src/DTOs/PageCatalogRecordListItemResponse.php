<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CatalogRecordListItemResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageCatalogRecordListItemResponse extends DTO
{
    #[Required]
    public KnowledgeBasePageInfo $paging;

    #[Required]
    public CatalogRecordListItemResponseArray $results;
}
