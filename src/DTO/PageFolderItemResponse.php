<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageFolderItemResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageFolderItemResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageFolderItemResponseResults $results;
}
