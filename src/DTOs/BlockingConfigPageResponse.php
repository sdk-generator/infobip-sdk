<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlockingConfigArray;
use \InfobipSDK\DTOs\BlockingConfigPageResponse\PageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlockingConfigPageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public BlockingConfigArray $results;
}
