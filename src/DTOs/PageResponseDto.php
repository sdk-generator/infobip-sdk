<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PageResponseDto\Results;
use \InfobipSDK\DTOs\PageResponseDto\Paging;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PageResponseDto extends DTO
{
    #[Required]
    public Paging $paging;

    #[Required]
    public Results $results;
}
