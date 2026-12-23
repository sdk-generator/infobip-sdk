<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\InteractionMemoryPageApiResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractionMemoryPageApiResponse extends DTO
{
    #[Required]
    public PageInfo3 $paging;

    #[Required]
    public InteractionMemoryPageApiResponseResults $results;
}
