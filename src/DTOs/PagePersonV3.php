<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PagePersonV3Results;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PagePersonV3 extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public PagePersonV3Results $results;
}
