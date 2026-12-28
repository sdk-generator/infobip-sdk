<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplatesApiResponsePaginated\Results;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplatesApiResponsePaginated extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public Results $results;
}
