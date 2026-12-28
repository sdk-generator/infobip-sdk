<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DailyLimitArray;
use \InfobipSDK\DTOs\BlockingConfigPageResponse\PageInfo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DailyLimitPageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public DailyLimitArray $results;
}
