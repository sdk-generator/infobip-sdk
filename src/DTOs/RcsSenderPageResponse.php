<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSenderBaseDataArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsSenderPageResponse extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public RcsSenderBaseDataArray $results;
}
