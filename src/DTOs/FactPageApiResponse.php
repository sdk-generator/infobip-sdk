<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FactPageApiResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FactPageApiResponse extends DTO
{
    #[Required]
    public PageInfo3 $paging;

    #[Required]
    public FactPageApiResponseResults $results;
}
