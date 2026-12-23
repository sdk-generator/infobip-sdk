<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DailyLimitPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DailyLimitPageResponse extends DTO
{
    #[Required]
    public PageInfo2 $paging;

    #[Required]
    public DailyLimitPageResponseResults $results;
}
