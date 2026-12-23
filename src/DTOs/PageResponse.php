<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageResponseResults $results;
}
