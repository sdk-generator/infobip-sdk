<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageArticleVersionDetailResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageArticleVersionDetailResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageArticleVersionDetailResponseResults $results;
}
