<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\PageResponseDtoResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageResponseDto extends DTO
{
    #[Required]
    public Paging2 $paging;

    #[Required]
    public PageResponseDtoResults $results;
}
