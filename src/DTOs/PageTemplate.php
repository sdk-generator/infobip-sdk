<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageTemplateResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageTemplate extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageTemplateResults $results;
}
