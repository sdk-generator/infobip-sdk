<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageTreeNodeResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageTreeNodeResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageTreeNodeResponseResults $results;
}
