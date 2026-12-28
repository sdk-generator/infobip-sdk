<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsTestNumberArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumberPageResponse extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public RcsTestNumberArray $results;
}
