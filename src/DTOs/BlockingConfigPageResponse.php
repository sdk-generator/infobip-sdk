<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlockingConfigPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockingConfigPageResponse extends DTO
{
    #[Required]
    public PageInfo2 $paging;

    #[Required]
    public BlockingConfigPageResponseResults $results;
}
