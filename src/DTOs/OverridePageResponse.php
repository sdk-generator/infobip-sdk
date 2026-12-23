<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OverridePageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OverridePageResponse extends DTO
{
    #[Required]
    public PageInfo2 $paging;

    #[Required]
    public OverridePageResponseResults $results;
}
