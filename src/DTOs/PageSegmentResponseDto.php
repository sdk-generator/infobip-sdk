<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageSegmentResponseDtoResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageSegmentResponseDto extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PageSegmentResponseDtoResults $results;
}
