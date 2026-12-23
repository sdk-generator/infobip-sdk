<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsTestNumberPageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RcsTestNumberPageResponse extends DTO
{
    #[Required]
    public PageInfo $paging;

    #[Required]
    public RcsTestNumberPageResponseResults $results;
}
