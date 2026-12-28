<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FolderItemResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageFolderItemResponse extends DTO
{
    #[Required]
    public KnowledgeBasePageInfo $paging;

    #[Required]
    public FolderItemResponseArray $results;
}
