<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageTemplate extends DTO
{
    #[Required]
    public KnowledgeBasePageInfo $paging;

    #[Required]
    public TemplateArray $results;
}
