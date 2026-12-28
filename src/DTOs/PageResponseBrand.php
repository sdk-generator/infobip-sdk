<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseBrand\Results;
use \SDKRuntime\Models\DTO;

final class PageResponseBrand extends DTO
{
    public KnowledgeBasePageInfo $paging;

    public Results $results;
}
