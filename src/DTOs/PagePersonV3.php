<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PersonV3Array;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PagePersonV3 extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public PersonV3Array $results;
}
