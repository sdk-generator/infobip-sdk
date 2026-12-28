<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CategoryItemResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageCategoryItemResponse extends DTO
{
    #[Required]
    public KnowledgeBasePageInfo $paging;

    #[Required]
    public CategoryItemResponseArray $results;
}
