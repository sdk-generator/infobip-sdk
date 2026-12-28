<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SegmentResponseDtoArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageSegmentResponseDto extends DTO
{
    #[Required]
    public PageArticleListItemResponsePageInfo $paging;

    #[Required]
    public SegmentResponseDtoArray $results;
}
